<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use App\Services\Seed\IdempotentSeeder;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        IdempotentSeeder::upsertMissing(
            TeamMember::class,
            IdempotentSeeder::loadJson('team.json'),
            function (array $row) {
                return [
                    'source_key' => $row['source_key'],
                    'slug' => $row['slug'],
                    'name' => $row['name'],
                    'role' => $row['role'],
                    'short_bio' => $row['short_bio'] ?? null,
                    'bio' => $row['bio'] ?? null,
                    'photo' => $row['photo_url'] ?? ($row['photo'] ?? null),
                    'technologies' => $row['technologies'] ?? [],
                    'color' => $row['color'] ?? '#0ea5e9',
                    'experience_years' => $row['experience_years'] ?? null,
                    'seniority_level' => $row['seniority_level'] ?? null,
                    'location' => $row['location'] ?? null,
                    'sort_order' => (int) ($row['sort_order'] ?? 0),
                    'is_active' => (bool) ($row['is_active'] ?? true),
                    'show_on_detail_page' => (bool) ($row['show_on_detail_page'] ?? true),
                ];
            }
        );
    }
}
