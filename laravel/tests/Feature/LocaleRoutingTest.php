<?php

namespace Tests\Feature;

use App\Support\Locale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleRoutingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'meowmatrix.force_https' => false,
            'meowmatrix.cms_host' => '',
            'meowmatrix.cms_url' => '',
            'meowmatrix.canonical_host' => 'meowmatrix.eu',
            'meowmatrix.site_url' => 'http://meowmatrix.eu',
            'meowmatrix.markets.eu.host' => 'meowmatrix.eu',
            'meowmatrix.markets.pl.host' => 'pl.meowmatrix.eu',
            'meowmatrix.markets.nl.host' => 'nl.meowmatrix.eu',
            'meowmatrix.markets.ie.host' => 'ie.meowmatrix.eu',
            'meowmatrix.markets.se.host' => 'se.meowmatrix.eu',
        ]);
    }

    public function test_poland_host_defaults_to_polish_without_prefix(): void
    {
        $response = $this->get('http://pl.meowmatrix.eu/');

        $response->assertOk();
        $response->assertSee('lang="pl"', false);
        $response->assertSee('Usługi'); // nav PL
        $this->assertSame('pl', app()->getLocale());
    }

    public function test_english_prefix_works_on_poland_host(): void
    {
        $response = $this->get('http://pl.meowmatrix.eu/en/');

        $response->assertOk();
        $response->assertSee('lang="en"', false);
        $response->assertSee('Services');
        $this->assertSame('en', app()->getLocale());
    }

    public function test_default_locale_prefix_redirects_on_poland_host(): void
    {
        $response = $this->get('http://pl.meowmatrix.eu/pl/services');

        $response->assertRedirect('/services');
        $this->assertSame(301, $response->getStatusCode());
    }

    public function test_netherlands_defaults_to_dutch(): void
    {
        $response = $this->get('http://nl.meowmatrix.eu/');

        $response->assertOk();
        $response->assertSee('lang="nl"', false);
        $response->assertSee('Diensten');
    }

    public function test_sweden_defaults_to_swedish(): void
    {
        $response = $this->get('http://se.meowmatrix.eu/');

        $response->assertOk();
        $response->assertSee('lang="sv"', false);
        $response->assertSee('Tjänster');
    }

    public function test_ireland_and_eu_default_to_english(): void
    {
        $this->get('http://ie.meowmatrix.eu/')->assertSee('lang="en"', false);
        $this->get('http://meowmatrix.eu/')->assertSee('lang="en"', false);
    }

    public function test_hreflang_is_reciprocal_with_one_url_per_language(): void
    {
        $expected = [
            'en' => 'http://meowmatrix.eu/',
            'en-IE' => 'http://ie.meowmatrix.eu/',
            'pl' => 'http://pl.meowmatrix.eu/',
            'nl' => 'http://nl.meowmatrix.eu/',
            'sv' => 'http://se.meowmatrix.eu/',
            'x-default' => 'http://meowmatrix.eu/',
        ];

        foreach (['meowmatrix.eu', 'pl.meowmatrix.eu', 'nl.meowmatrix.eu', 'ie.meowmatrix.eu', 'se.meowmatrix.eu'] as $host) {
            $html = $this->get('http://'.$host.'/')->assertOk()->getContent();
            preg_match_all('/<link rel="alternate" hreflang="([^"]+)" href="([^"]+)">/', $html, $matches, PREG_SET_ORDER);

            $byCode = [];
            foreach ($matches as $row) {
                $code = $row[1];
                $this->assertArrayNotHasKey($code, $byCode, $host.' duplicates hreflang='.$code);
                $byCode[$code] = $row[2];
            }

            foreach ($expected as $code => $url) {
                $this->assertSame($url, $byCode[$code] ?? null, $host.' hreflang='.$code);
            }

            $this->assertArrayNotHasKey('en-PL', $byCode, $host);
            $this->assertArrayNotHasKey('en-NL', $byCode, $host);
            $this->assertArrayNotHasKey('en-SE', $byCode, $host);
            $this->assertArrayNotHasKey('pl-GB', $byCode, $host);
        }
    }

    public function test_canonical_points_at_preferred_host_for_each_locale(): void
    {
        $cases = [
            // [request URL, expected canonical]
            ['http://meowmatrix.eu/', 'http://meowmatrix.eu/'],
            ['http://meowmatrix.eu/pl', 'http://pl.meowmatrix.eu/'],
            ['http://meowmatrix.eu/nl', 'http://nl.meowmatrix.eu/'],
            ['http://meowmatrix.eu/sv', 'http://se.meowmatrix.eu/'],
            ['http://pl.meowmatrix.eu/', 'http://pl.meowmatrix.eu/'],
            ['http://pl.meowmatrix.eu/en', 'http://meowmatrix.eu/'],
            ['http://pl.meowmatrix.eu/nl', 'http://nl.meowmatrix.eu/'],
            ['http://nl.meowmatrix.eu/', 'http://nl.meowmatrix.eu/'],
            ['http://nl.meowmatrix.eu/en', 'http://meowmatrix.eu/'],
            ['http://nl.meowmatrix.eu/pl', 'http://pl.meowmatrix.eu/'],
            ['http://se.meowmatrix.eu/', 'http://se.meowmatrix.eu/'],
            ['http://se.meowmatrix.eu/en', 'http://meowmatrix.eu/'],
            ['http://ie.meowmatrix.eu/', 'http://ie.meowmatrix.eu/'],
            ['http://ie.meowmatrix.eu/pl', 'http://pl.meowmatrix.eu/'],
            ['http://ie.meowmatrix.eu/sv', 'http://se.meowmatrix.eu/'],
        ];

        foreach ($cases as [$url, $canonical]) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertMatchesRegularExpression(
                '/<link rel="canonical" href="'.preg_quote($canonical, '/').'">/',
                $html,
                $url
            );
        }
    }

    public function test_language_switcher_still_offers_all_locales_on_each_host(): void
    {
        foreach (['meowmatrix.eu', 'pl.meowmatrix.eu', 'nl.meowmatrix.eu', 'ie.meowmatrix.eu', 'se.meowmatrix.eu'] as $host) {
            $html = $this->get('http://'.$host.'/')->assertOk()->getContent();
            $this->assertStringContainsString('data-language-switcher', $html, $host);
            foreach (['English', 'Polski', 'Nederlands', 'Svenska'] as $label) {
                $this->assertStringContainsString($label, $html, $host.' missing '.$label);
            }
        }
    }

    public function test_locale_path_helper(): void
    {
        $this->assertSame('/services', Locale::pathFor('/services', 'pl', 'pl'));
        $this->assertSame('/en/services', Locale::pathFor('/services', 'en', 'pl'));
        $this->assertSame('/pl/services', Locale::pathFor('/services', 'pl', 'eu'));
        $this->assertSame('/images/demos/x.jpg', Locale::pathFor('/images/demos/x.jpg', 'pl', 'eu'));
    }

    public function test_language_switcher_present(): void
    {
        $response = $this->get('http://pl.meowmatrix.eu/');

        $response->assertOk();
        $response->assertSee('data-language-switcher', false);
        $response->assertSee('Polski');
        $response->assertSee('English');
    }

    public function test_brief_document_title_is_localized(): void
    {
        $this->get('http://meowmatrix.eu/brief')
            ->assertOk()
            ->assertSee('<title>Project Brief Form | Technical Specification Intake</title>', false);

        $this->get('http://pl.meowmatrix.eu/brief')
            ->assertOk()
            ->assertSee('<title>Formularz briefu projektu | Przyjęcie specyfikacji technicznej</title>', false)
            ->assertDontSee('Project Brief Form | Technical Specification Intake', false);

        $this->get('http://nl.meowmatrix.eu/brief')
            ->assertOk()
            ->assertSee('<title>Projectbriefformulier | Intake technische specificatie</title>', false);

        $this->get('http://se.meowmatrix.eu/brief')
            ->assertOk()
            ->assertSee('<title>Projektbriefformulär | Intag av teknisk specifikation</title>', false);
    }
}
