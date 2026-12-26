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

    public function test_hreflang_includes_locale_alternates(): void
    {
        $response = $this->get('http://meowmatrix.eu/');

        $response->assertOk();
        $response->assertSee('hreflang="pl"', false);
        $response->assertSee('hreflang="nl"', false);
        $response->assertSee('hreflang="sv"', false);
        $response->assertSee('hreflang="x-default"', false);
        $response->assertDontSee('hreflang="pl-GB"', false);
        $response->assertDontSee('hreflang="nl-GB"', false);
        $response->assertDontSee('hreflang="sv-GB"', false);

        foreach (['meowmatrix.eu', 'pl.meowmatrix.eu', 'nl.meowmatrix.eu', 'ie.meowmatrix.eu', 'se.meowmatrix.eu'] as $host) {
            $html = $this->get('http://'.$host.'/')->assertOk()->getContent();
            preg_match_all('/hreflang="([^"]+)"/', $html, $matches);
            $this->assertNotEmpty($matches[1], $host);
            foreach ($matches[1] as $code) {
                $this->assertContains($code, ['en', 'en-IE', 'en-PL', 'en-NL', 'en-SE', 'pl', 'nl', 'sv', 'uk', 'x-default'], $host.' '.$code);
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
