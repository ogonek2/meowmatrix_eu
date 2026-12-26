<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Services\Seed\IdempotentSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        IdempotentSeeder::upsertMissing(
            BlogCategory::class,
            IdempotentSeeder::loadJson('blog-categories.json'),
            function (array $row) {
                return [
                    'source_key' => $row['source_key'],
                    'name' => $row['name'],
                    'slug' => $row['slug'],
                    'description' => $row['description'] ?? null,
                    'sort_order' => (int) ($row['sort_order'] ?? 0),
                    'is_active' => (bool) ($row['is_active'] ?? true),
                ];
            }
        );

        $posts = IdempotentSeeder::loadJson('blog-posts-en.json');
        if ($posts === []) {
            $this->command?->warn('blog-posts-en.json missing or empty — skip post import.');

            return;
        }

        foreach ($posts as $row) {
            $sourceKey = $row['source_key'] ?? null;
            if (! $sourceKey || BlogPost::query()->where('source_key', $sourceKey)->exists()) {
                continue;
            }

            $slug = $row['slug'] ?? Str::slug($row['title'] ?? 'post');
            if (BlogPost::query()->where('slug', $slug)->exists()) {
                continue;
            }

            $categoryId = null;
            if (! empty($row['category_name'])) {
                $category = BlogCategory::query()
                    ->where('name', $row['category_name'])
                    ->orWhere('slug', Str::slug($row['category_name']))
                    ->first();
                $categoryId = $category?->id;
            }

            $imagePath = $this->importImage($row['image_url'] ?? $row['image'] ?? null, $slug);
            $ogPath = $this->importImage($row['og_image_url'] ?? null, $slug.'-og') ?: $imagePath;

            $post = BlogPost::query()->create([
                'source_key' => $sourceKey,
                'blog_category_id' => $categoryId,
                'title' => $row['title'],
                'slug' => $slug,
                'excerpt' => $row['excerpt'] ?? null,
                'content' => $row['content'] ?? null,
                'author' => $row['author'] ?? 'MEOWMATRIX Team',
                'image' => $imagePath,
                'og_image' => $ogPath,
                'is_featured' => (bool) ($row['is_featured'] ?? false),
                'is_active' => (bool) ($row['is_active'] ?? true),
                'sort_order' => (int) ($row['sort_order'] ?? 0),
                'published_at' => $row['published_at'] ?? now(),
                'meta_title' => $row['meta_title'] ?? $row['title'],
                'meta_description' => $row['meta_description'] ?? Str::limit(strip_tags((string) ($row['excerpt'] ?? '')), 160),
                'meta_keywords' => is_array($row['tags'] ?? null)
                    ? implode(', ', $row['tags'])
                    : ($row['meta_keywords'] ?? null),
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
                        'source_key' => 'crm-blog-tag-'.$tagSlug,
                        'name' => $tagName,
                        'seeded' => true,
                    ]
                );
                $post->tags()->syncWithoutDetaching([$tag->id]);
            }
        }
    }

    protected function importImage(?string $url, string $basename): ?string
    {
        if (! is_string($url) || $url === '') {
            return null;
        }

        if (! Str::startsWith($url, ['http://', 'https://'])) {
            return $url;
        }

        // Prefer EU media copy; fall back to remote URL if download fails.
        try {
            $response = Http::timeout(20)->withHeaders([
                'User-Agent' => 'MEOWMATRIX-EU-Importer/1.0',
            ])->get($url);

            if (! $response->successful()) {
                return $url;
            }

            $ext = pathinfo(parse_url($url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION) ?: 'jpg';
            $ext = Str::lower(Str::limit(preg_replace('/[^a-z0-9]/i', '', $ext) ?: 'jpg', 5, ''));
            $relative = 'blog/'.Str::slug($basename).'-'.substr(sha1($url), 0, 8).'.'.$ext;

            Storage::disk('public')->put($relative, $response->body());

            return $relative;
        } catch (\Throwable) {
            return $url;
        }
    }
}
