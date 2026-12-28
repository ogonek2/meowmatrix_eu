<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Services\Seed\IdempotentSeeder;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        IdempotentSeeder::upsertMissing(
            Portfolio::class,
            IdempotentSeeder::loadJson('portfolio.json'),
            function (array $row) {
                return [
                    'source_key' => $row['source_key'],
                    'title' => $row['title'],
                    'slug' => $row['slug'],
                    'description' => $row['description'] ?? null,
                    'content' => $row['content'] ?? null,
                    'image' => $row['image_url'] ?? ($row['image'] ?? null),
                    'category' => $row['category'] ?? null,
                    'client_name' => $row['client_name'] ?? null,
                    'challenges' => $row['challenges'] ?? null,
                    'solutions' => $row['solutions'] ?? null,
                    'results' => $row['results'] ?? null,
                    'technologies' => $row['technologies'] ?? [],
                    'project_url' => $row['project_url'] ?? null,
                    'sort_order' => (int) ($row['sort_order'] ?? 0),
                    'is_featured' => (bool) ($row['is_featured'] ?? false),
                    'is_active' => (bool) ($row['is_active'] ?? true),
                    'meta_title' => $row['meta_title'] ?? null,
                    'meta_description' => $row['meta_description'] ?? null,
                ];
            }
        );
    }
}
