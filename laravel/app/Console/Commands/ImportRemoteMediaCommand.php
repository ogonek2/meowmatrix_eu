<?php

namespace App\Console\Commands;

use App\Models\MediaAsset;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ImportRemoteMediaCommand extends Command
{
    protected $signature = 'cms:import-media {--dry-run : Show what would be imported}';

    protected $description = 'Copy remote CDN image URLs from seeded CMS rows into local public storage';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $count = 0;

        $count += $this->importModel(Service::class, 'image', $dry);
        $count += $this->importModel(Portfolio::class, 'image', $dry);
        $count += $this->importModel(TeamMember::class, 'photo', $dry);
        $count += $this->importModel(Testimonial::class, 'avatar', $dry);

        $this->info(($dry ? 'Would import' : 'Imported')." {$count} remote assets.");

        return self::SUCCESS;
    }

    /**
     * @param  class-string  $model
     */
    protected function importModel(string $model, string $field, bool $dry): int
    {
        $imported = 0;

        $model::query()->whereNotNull($field)->each(function ($row) use ($field, $dry, &$imported) {
            $value = (string) $row->{$field};
            if (! Str::startsWith($value, ['http://', 'https://'])) {
                return;
            }

            if ($dry) {
                $this->line("{$model}#{$row->id} {$field}: {$value}");
                $imported++;

                return;
            }

            try {
                $response = Http::timeout(30)->get($value);
                if (! $response->successful()) {
                    $this->warn("Failed {$value}: HTTP ".$response->status());

                    return;
                }

                $ext = pathinfo(parse_url($value, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION) ?: 'bin';
                $ext = Str::lower(Str::limit($ext, 8, ''));
                $path = 'cms/imported/'.Str::uuid().'.'.$ext;
                Storage::disk('public')->put($path, $response->body());

                MediaAsset::query()->create([
                    'disk' => 'public',
                    'path' => $path,
                    'original_name' => basename(parse_url($value, PHP_URL_PATH) ?? $path),
                    'mime_type' => $response->header('Content-Type'),
                    'size' => strlen($response->body()),
                    'source_url' => $value,
                ]);

                $row->forceFill([$field => $path])->save();
                $imported++;
            } catch (Throwable $e) {
                $this->warn("Failed {$value}: ".$e->getMessage());
            }
        });

        return $imported;
    }
}
