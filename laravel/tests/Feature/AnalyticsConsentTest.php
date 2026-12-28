<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsConsentTest extends TestCase
{
    use RefreshDatabase;

    public function test_ga_markup_absent_when_measurement_id_empty(): void
    {
        config(['meowmatrix.analytics.ga_id' => '']);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('mm-ga-id', false)
            ->assertDontSee('googletagmanager.com/gtag/js', false)
            ->assertDontSee("gtag('consent'", false);
    }

    public function test_ga_consent_defaults_present_when_configured_but_script_not_hardcoded(): void
    {
        config(['meowmatrix.analytics.ga_id' => 'G-TESTMEASURE1']);

        $response = $this->get('/')->assertOk();
        $response->assertSee('name="mm-ga-id" content="G-TESTMEASURE1"', false);
        $response->assertSee("gtag('consent', 'default'", false);
        $response->assertSee('analytics_storage: \'denied\'', false);
        $response->assertSee('ad_storage: \'denied\'', false);
        // gtag.js must not be statically embedded — JS loads it only after Accept
        $response->assertDontSee('googletagmanager.com/gtag/js', false);
    }

    public function test_admin_layout_never_embeds_ga_measurement_meta(): void
    {
        config(['meowmatrix.analytics.ga_id' => 'G-TESTMEASURE1']);

        $this->get('/admin/login')
            ->assertOk()
            ->assertDontSee('mm-ga-id', false)
            ->assertDontSee("gtag('consent'", false);
    }
}
