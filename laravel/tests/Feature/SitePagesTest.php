<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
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
            'technologies' => ['Laravel', 'PHP'],
            'experience_years' => 8,
            'seniority_level' => 'senior',
            'location' => 'London',
            'is_active' => true,
            'show_on_detail_page' => true,
            'sort_order' => 1,
        ]);

        TeamMember::query()->create([
            'source_key' => 'test-team-2',
            'slug' => 'grace-hopper',
            'name' => 'Grace Hopper',
            'role' => 'Strategist',
            'short_bio' => 'Shapes product direction.',
            'is_active' => true,
            'show_on_detail_page' => true,
            'sort_order' => 2,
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

        $category = BlogCategory::query()->create([
            'source_key' => 'test-blog-cat-1',
            'name' => 'Web Development',
            'slug' => 'web-development',
            'is_active' => true,
        ]);

        BlogPost::query()->create([
            'source_key' => 'test-blog-1',
            'blog_category_id' => $category->id,
            'title' => 'How SEO supports European startups',
            'slug' => 'how-seo-supports-european-startups',
            'excerpt' => 'Practical SEO foundations for EU launches.',
            'content' => '<h2>Start with structure</h2><p>Clean HTML and clear intent help Google index your product site.</p>',
            'author' => 'MEOWMATRIX Team',
            'is_active' => true,
            'published_at' => now()->subDay(),
        ]);

        $this->get('/')->assertOk()->assertSee('MEOWMATRIX')->assertSee('Website development')->assertSee('How SEO supports European startups');
        $this->get('/services')->assertOk()->assertSee('Website development');
        $this->get('/services/website-development')->assertOk()->assertSee('FAQPage');
        $this->get('/cases')->assertOk()->assertSee('Stichting VOLYA');
        $this->get('/cases/stichting-volya')->assertOk()->assertSee('BreadcrumbList');
        $this->get('/blog')->assertOk()->assertSee('How SEO supports European startups');
        $this->get('/blog/how-seo-supports-european-startups')->assertOk()->assertSee('BlogPosting');
        $this->get('/team')->assertOk()->assertSee('Ada Lovelace')->assertSee('/team/ada-lovelace', false);
        $this->get('/team/ada-lovelace')
            ->assertOk()
            ->assertSee('Ada Lovelace')
            ->assertSee('Builds reliable products.')
            ->assertSee('Laravel')
            ->assertSee('London')
            ->assertSee('"@type": "Person"', false)
            ->assertSee('Contact the studio')
            ->assertSee('More teammates')
            ->assertSee('Grace Hopper')
            ->assertSee('/team/grace-hopper', false)
            ->assertDontSee('will appear here when it is added in the EU CMS')
            ->assertDontSee('Public detail for this teammate is limited');
        $this->get('/how-we-work')->assertOk();
        $this->get('/brief')->assertOk();
        $this->get('/faq')->assertOk()->assertSee('Do you work with EU clients?');
        $this->get('/privacy-policy')->assertOk();
        $sitemap = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        // short_open_tag-safe XML declaration (not a raw <?xml Blade tag)
        $sitemap->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false);
        $sitemap->assertSee('blog/how-seo-supports-european-startups', false);
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
        $this->get('/does-not-exist-xyz')->assertNotFound();
    }

    public function test_google_site_verification_meta_when_configured(): void
    {
        config(['meowmatrix.google_site_verification' => 'test-gsc-token']);

        $this->get('/')->assertOk()->assertSee('name="google-site-verification"', false)->assertSee('test-gsc-token');
    }

    public function test_pages_do_not_contain_cyrillic(): void
    {
        $this->seed();

        foreach (['/', '/services', '/cases', '/blog', '/team', '/faq', '/how-we-work'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('/[\x{0400}-\x{04FF}]/u', $html, $path);
        }
    }
}
