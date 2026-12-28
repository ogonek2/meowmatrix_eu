<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Services\Seed\IdempotentSeeder;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = IdempotentSeeder::loadJson('services.json');

        // First pass: roots
        $roots = array_values(array_filter($rows, fn ($r) => empty($r['parent_source_key'])));
        IdempotentSeeder::upsertMissing(Service::class, $roots, fn ($row) => $this->map($row));

        // Second pass: children
        $children = array_values(array_filter($rows, fn ($r) => ! empty($r['parent_source_key'])));
        IdempotentSeeder::upsertMissing(Service::class, $children, function (array $row) {
            $mapped = $this->map($row);
            $parent = Service::query()->where('source_key', $row['parent_source_key'])->first();
            $mapped['parent_id'] = $parent?->id;

            return $mapped;
        });
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    protected function map(array $row): array
    {
        return [
            'source_key' => $row['source_key'],
            'parent_id' => null,
            'title' => $row['title'],
            'slug' => $row['slug'],
            'lead' => $row['lead'] ?? null,
            'description' => $row['description'] ?? null,
            'content' => $row['content'] ?? null,
            'benefits' => $row['benefits'] ?? null,
            'features' => $row['features'] ?? null,
            'process_steps' => $row['process_steps'] ?? null,
            'technologies' => $row['technologies'] ?? [],
            'icon' => $row['icon'] ?? null,
            'image' => $row['image_url'] ?? ($row['image'] ?? null),
            'color' => $row['color'] ?? null,
            'sort_order' => (int) ($row['sort_order'] ?? 0),
            'is_active' => (bool) ($row['is_active'] ?? true),
            'listing_type' => (int) ($row['listing_type'] ?? 1),
            'meta_title' => $row['meta_title'] ?? null,
            'meta_description' => $row['meta_description'] ?? null,
        ];
    }
}
