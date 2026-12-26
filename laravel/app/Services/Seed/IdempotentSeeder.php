<?php

namespace App\Services\Seed;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class IdempotentSeeder
{
    /**
     * Insert-only by source_key. Never updates existing rows (preserves admin edits).
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<int, array<string, mixed>>  $rows
     * @param  callable(array<string, mixed>): array<string, mixed>  $mapper
     */
    public static function upsertMissing(string $modelClass, array $rows, callable $mapper): int
    {
        $created = 0;

        foreach ($rows as $row) {
            $attributes = $mapper($row);
            $sourceKey = $attributes['source_key'] ?? null;

            if (! $sourceKey) {
                continue;
            }

            $exists = $modelClass::query()->where('source_key', $sourceKey)->exists();
            if ($exists) {
                continue;
            }

            // Also skip if slug already taken by a non-seeded admin row
            if (! empty($attributes['slug'])) {
                $slugTaken = $modelClass::query()->where('slug', $attributes['slug'])->exists();
                if ($slugTaken) {
                    continue;
                }
            }

            $attributes['seeded'] = true;
            $modelClass::query()->create($attributes);
            $created++;
        }

        return $created;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function loadJson(string $relativePath): array
    {
        $path = database_path('seeders/data/'.$relativePath);
        if (! File::exists($path)) {
            return [];
        }

        $decoded = json_decode(File::get($path), true);

        return is_array($decoded['data'] ?? null) ? $decoded['data'] : (is_array($decoded) ? $decoded : []);
    }
}
