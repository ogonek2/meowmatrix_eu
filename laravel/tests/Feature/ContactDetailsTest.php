<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_use_honbadger_contact_email_without_messengers_or_tel(): void
    {
        SiteSetting::putValue('contact_email', ['value' => 'office@honbadger.com']);

        foreach (['/', '/privacy-policy', '/terms-of-service', '/cookie-policy'] as $path) {
            $response = $this->get($path);
            $response->assertOk();
            $response->assertSee('office@honbadger.com', false);
            $response->assertDontSee('office@meowmatrix.eu', false);
            $response->assertDontSee('t.me/', false);
            $response->assertDontSee('>Telegram<', false);
            $response->assertDontSee('WhatsApp', false);
            $response->assertDontSee('Viber', false);
            $response->assertDontSee('href="tel:', false);
        }

        $home = $this->get('/');
        $home->assertSee('"email": "office@honbadger.com"', false);
        $home->assertDontSee('meowmatrix_manager', false);
    }

    public function test_contact_email_helper_prefers_site_setting_over_config(): void
    {
        config(['meowmatrix.contact_email' => 'fallback@example.com']);
        SiteSetting::putValue('contact_email', ['value' => 'office@honbadger.com']);

        $this->assertSame('office@honbadger.com', contact_email());
    }

    public function test_contact_email_helper_falls_back_to_config(): void
    {
        config(['meowmatrix.contact_email' => 'office@honbadger.com']);

        $this->assertSame('office@honbadger.com', contact_email());
    }
}
