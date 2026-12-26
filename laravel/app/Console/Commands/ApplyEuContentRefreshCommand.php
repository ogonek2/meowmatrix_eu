<?php

namespace App\Console\Commands;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\Portfolio;
use App\Models\Redirect;
use App\Models\Service;
use App\Services\Seed\IdempotentSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Safe, idempotent content refresh for production EU DB (hp531495_meowmatrixeu).
 *
 * - Rewrites service EN copy + English slugs (by source_key)
 * - Upserts permanent path redirects (no chains)
 * - Inserts missing demo portfolios + market blog articles
 * - Never truncates tables; never deletes form_submissions / media / admin users
 */
class ApplyEuContentRefreshCommand extends Command
{
    protected $signature = 'meowmatrix:apply-eu-content-refresh
                            {--dry-run : Show counts without writing}
                            {--skip-services : Skip service rewrite + redirects}
                            {--skip-demos : Skip demo portfolio insert}
                            {--skip-articles : Skip market blog article insert}';

    protected $description = 'Apply EU EN service rewrites, slug 301s, demo cases, and country blog articles idempotently';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $this->info($dry ? 'Dry run — no writes.' : 'Applying EU content refresh…');

        $stats = [
            'services_updated' => 0,
            'redirects_upserted' => 0,
            'demos_upserted' => 0,
            'articles_created' => 0,
        ];

        DB::transaction(function () use ($dry, &$stats) {
            if (! $this->option('skip-services')) {
                $stats['services_updated'] = $this->applyServices($dry);
                $stats['redirects_upserted'] = $this->applyRedirects($dry);
            }
            if (! $this->option('skip-demos')) {
                $stats['demos_upserted'] = $this->applyDemos($dry);
            }
            if (! $this->option('skip-articles')) {
                $stats['articles_created'] = $this->applyArticles($dry);
            }
        });

        if (! $dry) {
            Cache::forget('mm.path_redirects');
        }

        $this->table(array_keys($stats), [array_values($stats)]);
        $this->info('Done. Form submissions, media, and unrelated CMS rows were not wiped.');

        return self::SUCCESS;
    }

    private function applyServices(bool $dry): int
    {
        $map = IdempotentSeeder::loadJson('services-slug-map.json');
        $rewrites = json_decode(
            (string) file_get_contents(database_path('seeders/data/services-en-rewrite.json')),
            true
        );
        if (! is_array($rewrites)) {
            $this->error('services-en-rewrite.json missing or invalid');

            return 0;
        }

        $byKey = [];
        foreach ($map as $row) {
            if (! empty($row['source_key'])) {
                $byKey[$row['source_key']] = $row;
            }
        }

        // Phase 1: move changing slugs to temporary unique values to avoid unique collisions
        $toUpdate = [];
        foreach ($byKey as $sourceKey => $row) {
            $service = Service::query()->where('source_key', $sourceKey)->first();
            if (! $service) {
                $this->warn("Service missing source_key={$sourceKey} — skip");

                continue;
            }
            $rewrite = $rewrites[$sourceKey] ?? null;
            if (! is_array($rewrite)) {
                $this->warn("No rewrite for {$sourceKey}");

                continue;
            }
            $toUpdate[] = compact('service', 'row', 'rewrite');
        }

        if ($dry) {
            return count($toUpdate);
        }

        foreach ($toUpdate as $item) {
            /** @var Service $service */
            $service = $item['service'];
            $newSlug = (string) $item['rewrite']['slug'];
            if ($service->slug !== $newSlug) {
                $service->slug = 'tmp-eu-'.$service->id.'-'.Str::random(4);
                $service->save();
            }
        }

        $updated = 0;
        foreach ($toUpdate as $item) {
            $service = $item['service']->fresh();
            $rewrite = $item['rewrite'];
            $service->fill([
                'title' => $rewrite['title'] ?? $service->title,
                'slug' => $rewrite['slug'] ?? $service->slug,
                'lead' => $rewrite['lead'] ?? $service->lead,
                'description' => $rewrite['description'] ?? $service->description,
                'content' => $rewrite['content'] ?? $service->content,
                'benefits' => $rewrite['benefits'] ?? $service->benefits,
                'features' => $rewrite['features'] ?? $service->features,
                'process_steps' => $rewrite['process_steps'] ?? $service->process_steps,
                'target_audience' => $rewrite['target_audience'] ?? $service->target_audience,
                'cta_title' => $rewrite['cta_title'] ?? $service->cta_title,
                'cta_subtitle' => $rewrite['cta_subtitle'] ?? $service->cta_subtitle,
                'meta_title' => $rewrite['meta_title'] ?? $service->meta_title,
                'meta_description' => $rewrite['meta_description'] ?? $service->meta_description,
            ]);
            $service->save();
            $updated++;
        }

        return $updated;
    }

    private function applyRedirects(bool $dry): int
    {
        $rows = IdempotentSeeder::loadJson('services-redirects.json');
        $count = 0;

        foreach ($rows as $index => $row) {
            $from = Redirect::normalizePath((string) ($row['from'] ?? ''));
            $to = Redirect::normalizePath((string) ($row['to'] ?? ''));
            if ($from === '/' || $to === '/' || $from === $to) {
                continue;
            }
            $sourceKey = 'svc-redirect-'.Str::slug(trim($from, '/'), '-');
            $payload = [
                'from_path' => $from,
                'to_path' => $to,
                'status_code' => (int) ($row['status_code'] ?? 301),
                'is_active' => true,
                'seeded' => true,
            ];

            if ($dry) {
                $count++;

                continue;
            }

            $existing = Redirect::query()
                ->where('source_key', $sourceKey)
                ->orWhere('from_path', $from)
                ->first();

            if ($existing) {
                $existing->fill(array_merge($payload, ['source_key' => $sourceKey]));
                $existing->save();
            } else {
                Redirect::query()->create(array_merge($payload, ['source_key' => $sourceKey]));
            }
            $count++;
        }

        // Resolve one-hop chains: if A→B and B→C, rewrite A→C
        if (! $dry) {
            $all = Redirect::query()->active()->get();
            $map = $all->mapWithKeys(fn (Redirect $r) => [$r->from_path => $r->to_path])->all();
            foreach ($all as $redirect) {
                $target = $redirect->to_path;
                $guard = 0;
                while (isset($map[$target]) && $guard < 5) {
                    $target = $map[$target];
                    $guard++;
                }
                if ($target !== $redirect->to_path && $target !== $redirect->from_path) {
                    $redirect->to_path = $target;
                    $redirect->save();
                }
            }
        }

        return $count;
    }

    private function applyDemos(bool $dry): int
    {
        $rows = IdempotentSeeder::loadJson('portfolio-demos.json');
        $touched = 0;

        foreach ($rows as $row) {
            $sourceKey = $row['source_key'] ?? null;
            if (! $sourceKey) {
                continue;
            }

            $image = $row['image_url'] ?? ($row['image'] ?? null);
            $existing = Portfolio::query()->where('source_key', $sourceKey)->first();

            if ($existing) {
                // Sync seeded demo visuals/copy without wiping admin-owned non-demo cases.
                if (! $existing->is_demo && ! $existing->seeded) {
                    continue;
                }
                if ($dry) {
                    $touched++;

                    continue;
                }
                $existing->fill([
                    'description' => $row['description'] ?? $existing->description,
                    'content' => $row['content'] ?? $existing->content,
                    'image' => $image ?: $existing->image,
                    'challenges' => $row['challenges'] ?? $existing->challenges,
                    'solutions' => $row['solutions'] ?? $existing->solutions,
                    'results' => $row['results'] ?? $existing->results,
                    'demo_label' => $row['demo_label'] ?? ($existing->demo_label ?: 'Demo / concept project'),
                    'demo_disclaimer' => $row['demo_disclaimer'] ?? $existing->demo_disclaimer,
                    'meta_description' => $row['meta_description'] ?? $existing->meta_description,
                    'is_demo' => true,
                    'markets' => $row['markets'] ?? $existing->markets,
                ]);
                $existing->save();
                $touched++;

                continue;
            }

            if (Portfolio::query()->where('slug', $row['slug'] ?? '')->exists()) {
                continue;
            }
            if ($dry) {
                $touched++;

                continue;
            }

            Portfolio::query()->create([
                'source_key' => $sourceKey,
                'title' => $row['title'],
                'slug' => $row['slug'],
                'description' => $row['description'] ?? null,
                'content' => $row['content'] ?? null,
                'image' => $image,
                'category' => $row['category'] ?? null,
                'client_name' => $row['client_name'] ?? null,
                'challenges' => $row['challenges'] ?? null,
                'solutions' => $row['solutions'] ?? null,
                'results' => $row['results'] ?? null,
                'technologies' => $row['technologies'] ?? null,
                'project_url' => $row['project_url'] ?? null,
                'sort_order' => (int) ($row['sort_order'] ?? 0),
                'is_featured' => (bool) ($row['is_featured'] ?? false),
                'is_demo' => true,
                'markets' => $row['markets'] ?? null,
                'demo_label' => $row['demo_label'] ?? 'Demo / concept project',
                'demo_disclaimer' => $row['demo_disclaimer'] ?? null,
                'is_active' => (bool) ($row['is_active'] ?? true),
                'meta_title' => $row['meta_title'] ?? null,
                'meta_description' => $row['meta_description'] ?? null,
                'seeded' => true,
            ]);
            $touched++;
        }

        return $touched;
    }

    private function applyArticles(bool $dry): int
    {
        $rows = IdempotentSeeder::loadJson('blog-market-articles.json');
        $created = 0;

        $category = BlogCategory::query()->firstOrCreate(
            ['slug' => 'web-development'],
            [
                'source_key' => 'eu-blog-cat-web-development',
                'name' => 'Web Development',
                'description' => 'Web development and digital delivery articles',
                'sort_order' => 1,
                'is_active' => true,
                'seeded' => true,
            ]
        );

        foreach ($rows as $row) {
            $sourceKey = $row['source_key'] ?? null;
            if (! $sourceKey) {
                continue;
            }
            if (BlogPost::query()->where('source_key', $sourceKey)->exists()) {
                continue;
            }
            $slug = $row['slug'] ?? Str::slug($row['title'] ?? 'post');
            if (BlogPost::query()->where('slug', $slug)->exists()) {
                continue;
            }
            if ($dry) {
                $created++;

                continue;
            }

            $post = BlogPost::query()->create([
                'source_key' => $sourceKey,
                'blog_category_id' => $category->id,
                'title' => $row['title'],
                'slug' => $slug,
                'excerpt' => $row['excerpt'] ?? null,
                'content' => $row['content'] ?? null,
                'author' => $row['author'] ?? 'MEOWMATRIX',
                'is_featured' => (bool) ($row['is_featured'] ?? false),
                'markets' => $row['markets'] ?? null,
                'is_active' => (bool) ($row['is_active'] ?? true),
                'sort_order' => (int) ($row['sort_order'] ?? 0),
                'published_at' => $row['published_at'] ?? now(),
                'meta_title' => $row['meta_title'] ?? $row['title'],
                'meta_description' => $row['meta_description'] ?? null,
                'seeded' => true,
            ]);

            foreach (($row['tags'] ?? []) as $tagName) {
                if (! is_string($tagName) || trim($tagName) === '') {
                    continue;
                }
                $tagSlug = Str::slug($tagName);
                $tag = BlogTag::query()->firstOrCreate(
                    ['slug' => $tagSlug],
                    [
                        'source_key' => 'eu-blog-tag-'.$tagSlug,
                        'name' => $tagName,
                        'seeded' => true,
                    ]
                );
                $post->tags()->syncWithoutDetaching([$tag->id]);
            }

            $created++;
        }

        return $created;
    }
}
