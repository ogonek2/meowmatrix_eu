<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'company_tagline' => ['value' => 'Ukrainian product studio working with clients across Europe'],
            'contact_email' => ['value' => 'office@meowmatrix.eu'],
        ];

        foreach ($defaults as $key => $payload) {
            if (SiteSetting::query()->where('key', $key)->exists()) {
                continue;
            }
            SiteSetting::query()->create([
                'key' => $key,
                'value' => $payload,
            ]);
        }
    }
}
