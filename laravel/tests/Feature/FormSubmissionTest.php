<?php

namespace Tests\Feature;

use App\Models\FormSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_consultation_is_saved_even_without_telegram(): void
    {
        config([
            'meowmatrix.telegram.bot_token' => null,
            'meowmatrix.telegram.chat_id' => null,
        ]);

        $response = $this->postJson('/consultation', [
            'email' => 'alex@example.com',
            'message' => 'Hello from Europe',
            'consent_privacy' => '1',
        ]);

        $response->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('form_submissions', [
            'type' => 'consultation',
            'email' => 'alex@example.com',
            'name' => 'alex',
            'is_spam' => 0,
        ]);
    }

    public function test_consultation_requires_email_and_privacy_consent(): void
    {
        $this->postJson('/consultation', [
            'message' => 'No email',
            'consent_privacy' => '1',
        ])->assertStatus(422);

        $this->postJson('/consultation', [
            'email' => 'alex@example.com',
        ])->assertStatus(422);
    }

    public function test_honeypot_marks_spam_but_returns_ok(): void
    {
        $response = $this->postJson('/consultation', [
            'email' => 'bot@example.com',
            'consent_privacy' => '1',
            'website_url' => 'https://spam.example',
        ]);

        $response->assertOk()->assertJson(['ok' => true]);

        $row = FormSubmission::query()->first();
        $this->assertNotNull($row);
        $this->assertTrue($row->is_spam);
        $this->assertSame('spam', $row->status);
    }

    public function test_brief_is_saved(): void
    {
        $response = $this->postJson('/brief', [
            'name' => 'Sam',
            'email' => 'sam@example.com',
            'project_type' => 'E-commerce',
            'budget' => '€25k–50k',
            'consent_privacy' => '1',
        ]);

        $response->assertOk()->assertJson(['ok' => true]);
        $this->assertDatabaseHas('form_submissions', [
            'type' => 'brief',
            'email' => 'sam@example.com',
        ]);
    }
}
