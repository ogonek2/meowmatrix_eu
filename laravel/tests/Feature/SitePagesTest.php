<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_core_pages_render(): void
    {
        Service::query()->create([
            'source_key' => 'test-service-1',
            'title' => 'Website development',
            'slug' => 'website-development',
            'lead' => 'Corporate websites for European teams.',
            'is_active' => true,
            'listing_type' => 1,
            'sort_order' => 1,
        ]);

        Portfolio::query()->create([
            'source_key' => 'test-case-1',
            'title' => 'Stichting VOLYA',
            'slug' => 'stichting-volya',
            'description' => 'Nonprofit platform in the Netherlands.',
            'is_active' => true,
        ]);

        TeamMember::query()->create([
            'source_key' => 'test-team-1',
            'slug' => 'ada-lovelace',
            'name' => 'Ada Lovelace',
            'role' => 'Engineer',
            'short_bio' => 'Builds reliable products.',
            'is_active' => true,
            'show_on_detail_page' => true,
        ]);

        Testimonial::query()->create([
            'source_key' => 'test-t-1',
            'client_name' => 'Client',
            'content' => 'Great collaboration.',
            'is_active' => true,
        ]);

        Faq::query()->create([
            'source_key' => 'test-faq-1',
            'question' => 'Do you work with EU clients?',
            'answer' => '<p>Yes.</p>',
            'is_active' => true,
        ]);

        $this->get('/')->assertOk()->assertSee('MEOWMATRIX')->assertSee('Website development');
        $this->get('/services')->assertOk()->assertSee('Website development');
        $this->get('/services/website-development')->assertOk();
        $this->get('/cases')->assertOk()->assertSee('Stichting VOLYA');
        $this->get('/cases/stichting-volya')->assertOk();
        $this->get('/team')->assertOk()->assertSee('Ada Lovelace');
        $this->get('/team/ada-lovelace')->assertOk();
        $this->get('/how-we-work')->assertOk();
        $this->get('/brief')->assertOk();
        $this->get('/faq')->assertOk()->assertSee('Do you work with EU clients?');
        $this->get('/privacy-policy')->assertOk();
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        $this->get('/does-not-exist-xyz')->assertNotFound();
    }

    public function test_pages_do_not_contain_cyrillic(): void
    {
        $this->seed();

        foreach (['/', '/services', '/cases', '/team', '/faq', '/how-we-work'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('/[\x{0400}-\x{04FF}]/u', $html, $path);
        }
    }
}
