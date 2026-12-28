<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Portfolio;
use App\Models\Redirect;
use App\Models\Service;
use App\Support\Host;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketHostsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'meowmatrix.force_https' => false,
            'meowmatrix.cms_host' => 'cms.meowmatrix.eu',
            'meowmatrix.cms_url' => 'https://cms.meowmatrix.eu',
            'meowmatrix.canonical_host' => 'meowmatrix.eu',
            'meowmatrix.site_url' => 'https://meowmatrix.eu',
            'meowmatrix.markets.eu.host' => 'meowmatrix.eu',
            'meowmatrix.markets.pl.host' => 'pl.meowmatrix.eu',
            'meowmatrix.markets.nl.host' => 'nl.meowmatrix.eu',
            'meowmatrix.markets.ie.host' => 'ie.meowmatrix.eu',
            'meowmatrix.markets.se.host' => 'se.meowmatrix.eu',
        ]);
    }

    public function test_poland_host_serves_localised_home_and_self_canonical(): void
    {
        $response = $this->get('http://pl.meowmatrix.eu/');

        $response->assertOk();
        $response->assertSee('lang="pl"', false);
        $response->assertSee('BLIK');
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('pl.meowmatrix.eu', false);
        $response->assertSee('hreflang="pl"', false);
        $response->assertSee('hreflang="nl"', false);
    }

    public function test_country_switcher_present(): void
    {
        $this->get('http://meowmatrix.eu/')
            ->assertOk()
            ->assertSee('data-country-switcher', false)
            ->assertSee('pl.meowmatrix.eu', false);
    }

    public function test_service_slug_redirect_is_permanent_and_chain_free(): void
    {
        Service::query()->create([
            'source_key' => 'crm-service-82',
            'title' => 'Branding',
            'slug' => 'branding',
            'is_active' => true,
            'listing_type' => 1,
            'sort_order' => 1,
            'seeded' => true,
        ]);

        Redirect::query()->create([
            'source_key' => 'svc-redirect-services-brending',
            'from_path' => '/services/brending',
            'to_path' => '/services/branding',
            'status_code' => 301,
            'is_active' => true,
            'seeded' => true,
        ]);

        $this->get('http://meowmatrix.eu/services/brending')
            ->assertRedirect('/services/branding');

        $this->get('http://pl.meowmatrix.eu/services/brending')
            ->assertRedirect('/services/branding');
    }

    public function test_demo_cases_are_labelled_and_market_scoped(): void
    {
        Portfolio::query()->create([
            'source_key' => 'demo-portfolio-pl-1',
            'title' => 'NordKnit Outfitters — D2C knitwear storefront (demo)',
            'slug' => 'demo-pl-nordknit-store',
            'description' => 'Demo case',
            'content' => '<p>Demo</p>',
            'is_demo' => true,
            'markets' => ['pl', 'eu'],
            'demo_label' => 'Demo / concept project',
            'demo_disclaimer' => 'Illustrative only.',
            'is_active' => true,
            'sort_order' => 1,
            'seeded' => true,
        ]);

        Portfolio::query()->create([
            'source_key' => 'demo-portfolio-se-only',
            'title' => 'Sweden-only demo',
            'slug' => 'demo-se-only',
            'description' => 'SE only',
            'is_demo' => true,
            'markets' => ['se'],
            'is_active' => true,
            'sort_order' => 2,
            'seeded' => true,
        ]);

        $this->get('http://pl.meowmatrix.eu/cases')
            ->assertOk()
            ->assertSee('Demo / concept project', false)
            ->assertSee('NordKnit', false)
            ->assertDontSee('Sweden-only demo', false);

        $this->get('http://pl.meowmatrix.eu/cases/demo-pl-nordknit-store')
            ->assertOk()
            ->assertSee('Demo / concept project', false)
            ->assertSee('Illustrative only', false);
    }

    public function test_market_articles_appear_on_country_and_main(): void
    {
        BlogPost::query()->create([
            'source_key' => 'eu-market-article-pl-test',
            'title' => 'Online Stores in Poland: BLIK test',
            'slug' => 'online-store-poland-blik-parcel-lockers-allegro',
            'excerpt' => 'BLIK article',
            'content' => '<p>BLIK and Allegro context</p>',
            'markets' => ['pl', 'eu'],
            'is_active' => true,
            'published_at' => now()->subHour(),
            'seeded' => true,
        ]);

        $this->get('http://meowmatrix.eu/blog/online-store-poland-blik-parcel-lockers-allegro')
            ->assertOk()
            ->assertSee('BLIK', false);

        $this->get('http://pl.meowmatrix.eu/blog/online-store-poland-blik-parcel-lockers-allegro')
            ->assertOk()
            ->assertSee('BLIK', false);
    }

    public function test_cms_host_still_configured(): void
    {
        $this->assertSame('cms.meowmatrix.eu', config('meowmatrix.cms_host'));
        $this->assertTrue(Host::cmsConfigured());
    }

    public function test_sitemap_uses_current_market_host(): void
    {
        $this->get('http://nl.meowmatrix.eu/sitemap.xml')
            ->assertOk()
            ->assertSee('nl.meowmatrix.eu', false);
    }

    public function test_sitemap_lists_only_canonical_locale_urls_per_host(): void
    {
        $expectations = [
            'meowmatrix.eu' => [
                'include' => ['http://meowmatrix.eu/', 'http://meowmatrix.eu/services'],
                'exclude' => ['http://meowmatrix.eu/pl', 'http://meowmatrix.eu/nl', 'http://meowmatrix.eu/sv', 'pl.meowmatrix.eu', 'nl.meowmatrix.eu'],
            ],
            'pl.meowmatrix.eu' => [
                'include' => ['http://pl.meowmatrix.eu/', 'http://pl.meowmatrix.eu/services'],
                'exclude' => ['http://pl.meowmatrix.eu/en', 'http://pl.meowmatrix.eu/nl', 'http://pl.meowmatrix.eu/sv', 'meowmatrix.eu/pl'],
            ],
            'nl.meowmatrix.eu' => [
                'include' => ['http://nl.meowmatrix.eu/', 'http://nl.meowmatrix.eu/services'],
                'exclude' => ['http://nl.meowmatrix.eu/en', 'http://nl.meowmatrix.eu/pl', 'http://nl.meowmatrix.eu/sv'],
            ],
            'ie.meowmatrix.eu' => [
                'include' => ['http://ie.meowmatrix.eu/', 'http://ie.meowmatrix.eu/services'],
                'exclude' => ['http://ie.meowmatrix.eu/pl', 'http://ie.meowmatrix.eu/nl', 'http://ie.meowmatrix.eu/sv'],
            ],
            'se.meowmatrix.eu' => [
                'include' => ['http://se.meowmatrix.eu/', 'http://se.meowmatrix.eu/services'],
                'exclude' => ['http://se.meowmatrix.eu/en', 'http://se.meowmatrix.eu/pl', 'http://se.meowmatrix.eu/nl'],
            ],
        ];

        foreach ($expectations as $host => $rules) {
            $xml = $this->get('http://'.$host.'/sitemap.xml')->assertOk()->getContent();
            preg_match_all('#<loc>([^<]+)</loc>#', $xml, $matches);
            $locs = $matches[1];
            $this->assertNotEmpty($locs, $host);

            foreach ($rules['include'] as $url) {
                $this->assertContains($url, $locs, $host.' missing '.$url);
            }
            foreach ($rules['exclude'] as $needle) {
                foreach ($locs as $loc) {
                    $this->assertStringNotContainsString($needle, $loc, $host.' should not list '.$loc);
                }
            }

            // Exactly one locale owned per host → no /en|/pl|/nl|/sv prefixes on that host's locs
            foreach ($locs as $loc) {
                $this->assertDoesNotMatchRegularExpression('#://'.$host.'/(en|pl|nl|sv)(/|$)#', $loc, $host.' non-default locale in sitemap: '.$loc);
            }
        }
    }
}
