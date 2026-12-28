<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Portfolio;
use App\Models\Redirect;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ApplyEuContentRefreshTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_rewrites_service_slug_and_creates_redirect_and_demo(): void
    {
        Service::query()->create([
            'source_key' => 'crm-service-82',
            'title' => 'Brending',
            'slug' => 'brending',
            'lead' => 'broken',
            'is_active' => true,
            'listing_type' => 1,
            'sort_order' => 1,
            'seeded' => true,
        ]);

        // Minimal sibling so rewrite file keys exist for at least this service;
        // command skips missing source_keys.
        $this->assertFileExists(database_path('seeders/data/services-en-rewrite.json'));
        $this->assertFileExists(database_path('seeders/data/services-redirects.json'));
        $this->assertFileExists(database_path('seeders/data/portfolio-demos.json'));
        $this->assertFileExists(database_path('seeders/data/blog-market-articles.json'));

        Artisan::call('meowmatrix:apply-eu-content-refresh');

        $service = Service::query()->where('source_key', 'crm-service-82')->first();
        $this->assertNotNull($service);
        $this->assertSame('branding', $service->slug);
        $this->assertSame('Branding', $service->title);
        $this->assertStringNotContainsString('Brending', (string) $service->title);

        $redirect = Redirect::query()->where('from_path', '/services/brending')->first();
        $this->assertNotNull($redirect);
        $this->assertSame('/services/branding', $redirect->to_path);
        $this->assertSame(301, $redirect->status_code);

        $this->assertGreaterThanOrEqual(12, Portfolio::query()->where('is_demo', true)->count());
        $this->assertGreaterThanOrEqual(8, BlogPost::query()->whereNotNull('markets')->count());

        $demo = Portfolio::query()->where('source_key', 'demo-portfolio-pl-1')->first();
        $this->assertNotNull($demo);
        $this->assertNotEmpty($demo->image);
        $this->assertStringContainsString('images/demos/', (string) $demo->image);

        // Idempotent second run still syncs demo images
        Artisan::call('meowmatrix:apply-eu-content-refresh');
        $this->assertSame(12, Portfolio::query()->where('is_demo', true)->count());
        $this->assertSame(
            'images/demos/demo-pl-nordknit-store.jpg',
            Portfolio::query()->where('source_key', 'demo-portfolio-pl-1')->value('image')
        );
    }
}
