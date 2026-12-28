<?php

namespace Tests\Feature;

use App\Models\BlogPost;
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

    public function test_repair_defects_replaces_mangled_brand_but_keeps_manual_edits(): void
    {
        $post = BlogPost::query()->create([
            'source_key' => 'crm-blog-39',
            'title' => 'How servers work',
            'slug' => 'how-servers-work-and-why-every-project-needs-them',
            'excerpt' => 'English excerpt',
            'content' => '<p>English content</p>',
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 1,
            'seeded' => true,
            'published_at' => now(),
        ]);

        $seed = collect(json_decode(
            (string) file_get_contents(database_path('seeders/data/i18n/blog-posts-pl.json')),
            true
        ))->firstWhere('source_key', 'crm-blog-39');
        $this->assertIsArray($seed);

        $post->saveTranslation('pl', [
            'title' => 'Manual CMS Polish title that must survive',
            'meta_title' => 'Jak działają serwery i dlaczego witryny ich potrzebują | MiauMatrix',
            'excerpt' => $seed['excerpt'],
            'content' => $seed['content'],
            'meta_description' => $seed['meta_description'],
        ]);

        Artisan::call('meowmatrix:apply-i18n-translations', [
            '--repair-defects' => true,
            '--locale' => ['pl'],
        ]);

        $post->refresh();
        $this->assertSame('Manual CMS Polish title that must survive', $post->translated('title', 'pl'));
        $this->assertSame($seed['meta_title'], $post->translated('meta_title', 'pl'));
        $this->assertStringNotContainsString('MiauMatrix', (string) $post->translated('meta_title', 'pl'));
        $this->assertStringContainsString('MeowMatrix', (string) $post->translated('meta_title', 'pl'));
    }
}
