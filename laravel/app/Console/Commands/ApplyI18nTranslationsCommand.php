<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\IdempotentSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Upsert PL/NL/SV translations for seeded CMS content without wiping data.
 *
 * php artisan meowmatrix:apply-i18n-translations
 */
class ApplyI18nTranslationsCommand extends Command
{
    protected $signature = 'meowmatrix:apply-i18n-translations
                            {--dry-run : Report counts without writing}
                            {--locale=* : Limit to locale codes (pl,nl,sv)}
                            {--only-missing : Fill empty translation fields and leave existing CMS edits unchanged}
                            {--repair-defects : Fill empty fields and replace defective or previously seeded values; leave other CMS edits unchanged}';

    protected $description = 'Idempotently upsert i18n translations for services, cases, team, testimonials, FAQs, and articles';

    /**
     * Known machine-translation / seed defects that should always be replaced.
     *
     * @var list<string>
     */
    private const DEFECT_MARKERS = [
        'MiauwMatrix',
        'MiauMatrix',
        'Miau Matrix',
        'Miauw Matrix',
        '⟦',
        '⟧',
        'API⟧',
        'ODPOCZYNEK',
        'MYDŁO',
    ];

    public function handle(): int
    {
        if (! Schema::hasTable('translations')) {
            $this->error('translations table missing — run migrations first.');

            return self::FAILURE;
        }

        $dry = (bool) $this->option('dry-run');
        $onlyMissing = (bool) $this->option('only-missing');
        $repairDefects = (bool) $this->option('repair-defects');
        if ($onlyMissing && $repairDefects) {
            $this->error('Use either --only-missing or --repair-defects, not both.');

            return self::FAILURE;
        }

        $locales = $this->option('locale') ?: ['pl', 'nl', 'sv'];
        $locales = array_values(array_intersect($locales, ['pl', 'nl', 'sv']));

        $stats = [
            'services' => 0,
            'demos' => 0,
            'cases' => 0,
            'team' => 0,
            'testimonials' => 0,
            'faqs' => 0,
            'market_blogs' => 0,
            'blog_posts' => 0,
        ];

        DB::transaction(function () use ($dry, $onlyMissing, $repairDefects, $locales, &$stats) {
            foreach ($locales as $locale) {
                $stats['services'] += $this->upsertMorph(
                    Service::class,
                    "i18n/services-{$locale}.json",
                    $locale,
                    $dry,
                    onlyMissing: $onlyMissing,
                    repairDefects: $repairDefects
                );
                $stats['demos'] += $this->upsertMorph(
                    Portfolio::class,
                    "i18n/demos-{$locale}.json",
                    $locale,
                    $dry,
                    onlyMissing: $onlyMissing,
                    repairDefects: $repairDefects
                );
                $stats['cases'] += $this->upsertMorph(
                    Portfolio::class,
                    "i18n/cases-{$locale}.json",
                    $locale,
                    $dry,
                    onlyMissing: $onlyMissing,
                    repairDefects: $repairDefects
                );
                $stats['team'] += $this->upsertMorph(
                    TeamMember::class,
                    "i18n/team-{$locale}.json",
                    $locale,
                    $dry,
                    onlyMissing: $onlyMissing,
                    repairDefects: $repairDefects
                );
                $stats['testimonials'] += $this->upsertMorph(
                    Testimonial::class,
                    "i18n/testimonials-{$locale}.json",
                    $locale,
                    $dry,
                    onlyMissing: $onlyMissing,
                    repairDefects: $repairDefects
                );
                $stats['faqs'] += $this->upsertMorph(
                    Faq::class,
                    "i18n/faq-{$locale}.json",
                    $locale,
                    $dry,
                    fieldKeys: ['question', 'answer'],
                    onlyMissing: $onlyMissing,
                    repairDefects: $repairDefects
                );
                $stats['market_blogs'] += $this->upsertMorph(
                    BlogPost::class,
                    "i18n/market-blog-{$locale}.json",
                    $locale,
                    $dry,
                    onlyMissing: $onlyMissing,
                    repairDefects: $repairDefects
                );
                $stats['blog_posts'] += $this->upsertMorph(
                    BlogPost::class,
                    "i18n/blog-posts-{$locale}.json",
                    $locale,
                    $dry,
                    onlyMissing: $onlyMissing,
                    repairDefects: $repairDefects
                );
            }
        });

        $this->table(array_keys($stats), [array_values($stats)]);
        $this->info($dry ? 'Dry run only — no rows written.' : 'i18n translations applied. Form submissions/media untouched.');

        return self::SUCCESS;
    }

    /**
     * @param  class-string  $modelClass
     * @param  list<string>|null  $fieldKeys
     */
    private function upsertMorph(
        string $modelClass,
        string $relative,
        string $locale,
        bool $dry,
        ?array $fieldKeys = null,
        bool $onlyMissing = false,
        bool $repairDefects = false
    ): int {
        $path = database_path('seeders/data/'.$relative);
        if (! is_file($path)) {
            return 0;
        }

        $rows = $this->loadJsonRows($path);
        if ($rows === []) {
            return 0;
        }

        $baselines = [];
        if ($repairDefects) {
            $baselinePath = database_path('seeders/data/i18n/baselines/'.basename($relative));
            if (is_file($baselinePath)) {
                foreach ($this->loadJsonRows($baselinePath) as $baselineRow) {
                    $key = $baselineRow['source_key'] ?? null;
                    if (is_string($key) && $key !== '') {
                        $baselines[$key] = $baselineRow;
                    }
                }
            }
        }

        $count = 0;
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $sourceKey = $row['source_key'] ?? null;
            if (! $sourceKey) {
                continue;
            }

            /** @var \Illuminate\Database\Eloquent\Model|null $model */
            $model = $modelClass::query()->where('source_key', $sourceKey)->first();
            if (! $model) {
                continue;
            }

            $fields = $row;
            unset($fields['source_key'], $fields['id'], $fields['image'], $fields['image_url'], $fields['sort_order'], $fields['is_active'], $fields['is_demo'], $fields['is_featured'], $fields['markets'], $fields['results'], $fields['category'], $fields['project_url']);

            if ($fieldKeys) {
                $fields = array_intersect_key($fields, array_flip($fieldKeys));
            }

            // Only keep attributes the model marks translatable when available
            if (method_exists($model, 'translatableAttributes')) {
                $allowed = $model->translatableAttributes();
                if ($allowed !== []) {
                    $fields = array_intersect_key($fields, array_flip($allowed));
                }
            }

            // Drop null/empty values so shared base fields (e.g. EN slug) stay intact.
            $fields = array_filter(
                $fields,
                static fn ($value) => $value !== null && $value !== '' && $value !== []
            );

            $existing = method_exists($model, 'getTranslationFields')
                ? $model->getTranslationFields($locale)
                : [];
            $baseline = $baselines[$sourceKey] ?? [];

            if ($onlyMissing || $repairDefects) {
                foreach ($fields as $key => $value) {
                    if (! array_key_exists($key, $existing)) {
                        continue;
                    }
                    $current = $existing[$key];
                    if ($current === null || $current === '' || $current === []) {
                        continue;
                    }
                    if ($onlyMissing) {
                        unset($fields[$key]);

                        continue;
                    }
                    // --repair-defects: replace defective or previously seeded values only.
                    if ($this->valueEquals($current, $value)) {
                        unset($fields[$key]);

                        continue;
                    }
                    if ($this->isDefectiveValue($current)) {
                        continue;
                    }
                    if (array_key_exists($key, $baseline) && $this->valueEquals($current, $baseline[$key])) {
                        continue;
                    }
                    unset($fields[$key]);
                }
            }

            if ($fields === []) {
                continue;
            }

            $count++;
            if ($dry) {
                continue;
            }

            $model->saveTranslation($locale, $fields);
        }

        return $count;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function loadJsonRows(string $path): array
    {
        $rows = json_decode((string) file_get_contents($path), true);
        if (! is_array($rows)) {
            return [];
        }
        if (isset($rows['data']) && is_array($rows['data'])) {
            $rows = $rows['data'];
        }

        return array_values(array_filter($rows, 'is_array'));
    }

    private function isDefectiveValue(mixed $value): bool
    {
        if (! is_string($value) || $value === '') {
            return false;
        }

        foreach (self::DEFECT_MARKERS as $marker) {
            if (str_contains($value, $marker)) {
                return true;
            }
        }

        return false;
    }

    private function valueEquals(mixed $left, mixed $right): bool
    {
        if (is_string($left) && is_string($right)) {
            return $left === $right;
        }

        return json_encode($left, JSON_UNESCAPED_UNICODE) === json_encode($right, JSON_UNESCAPED_UNICODE);
    }
}
