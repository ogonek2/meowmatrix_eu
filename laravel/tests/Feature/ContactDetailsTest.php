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
            // No public company messenger/phone links (visitor messenger preference UI may still name channels)
            $response->assertDontSee('t.me/', false);
            $response->assertDontSee('wa.me/', false);
            $response->assertDontSee('api.whatsapp.com', false);
            $response->assertDontSee('viber://', false);
            $response->assertDontSee('href="tel:', false);
            $response->assertDontSee('meowmatrix_manager', false);
        }

        // Legal pages must not advertise company Telegram / WhatsApp / Viber contacts
        foreach (['/privacy-policy', '/terms-of-service', '/cookie-policy'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertDontSee('>Telegram<', false)
                ->assertDontSee('WhatsApp', false)
                ->assertDontSee('Viber', false);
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
