<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Services\Seed\IdempotentSeeder;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        IdempotentSeeder::upsertMissing(
            Faq::class,
            IdempotentSeeder::loadJson('faq.json'),
            function (array $row) {
                return [
                    'source_key' => $row['source_key'],
                    'question' => $row['question'],
                    'answer' => $row['answer'],
                    'sort_order' => (int) ($row['sort_order'] ?? 0),
                    'is_active' => (bool) ($row['is_active'] ?? true),
                ];
            }
        );
    }
}
