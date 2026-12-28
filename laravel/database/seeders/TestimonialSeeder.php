<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Services\Seed\IdempotentSeeder;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        IdempotentSeeder::upsertMissing(
            Testimonial::class,
            IdempotentSeeder::loadJson('testimonials.json'),
            function (array $row) {
                return [
                    'source_key' => $row['source_key'],
                    'client_name' => $row['client_name'],
                    'client_position' => $row['client_position'] ?? null,
                    'client_company' => $row['client_company'] ?? null,
                    'content' => $row['content'],
                    'rating' => (int) ($row['rating'] ?? 5),
                    'avatar' => $row['avatar_url'] ?? ($row['avatar'] ?? null),
                    'sort_order' => (int) ($row['sort_order'] ?? 0),
                    'is_active' => (bool) ($row['is_active'] ?? true),
                ];
            }
        );
    }
}
