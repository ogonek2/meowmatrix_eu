<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ApplyI18nTranslationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_upserts_service_translations_idempotently(): void
    {
        $service = Service::query()->create([
            'source_key' => 'crm-service-9',
            'title' => 'Website development',
            'slug' => 'website-development',
            'is_active' => true,
            'listing_type' => 1,
            'sort_order' => 1,
            'seeded' => true,
        ]);

        Artisan::call('meowmatrix:apply-i18n-translations');

        $this->assertDatabaseHas('translations', [
            'translatable_type' => Service::class,
            'translatable_id' => $service->id,
            'locale' => 'pl',
        ]);

        $service->refresh();
        $this->assertSame('Website development', $service->title);
        $this->assertNotSame('Website development', $service->translated('title', 'pl'));

        Artisan::call('meowmatrix:apply-i18n-translations');
        $this->assertSame(1, $service->translations()->where('locale', 'pl')->count());
    }
}
