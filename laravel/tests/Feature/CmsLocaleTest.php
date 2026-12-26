<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Translation;
use App\Models\User;
use App\Support\CmsLocale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CmsLocaleTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        return User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password-password'),
        ]);
    }

    public function test_login_with_cms_locale_pl_sets_session(): void
    {
        $user = $this->adminUser();

        $this->post('/admin/login', [
            'cms_locale' => 'pl',
            'email' => $user->email,
            'password' => 'password-password',
        ])->assertRedirect('/admin');

        $this->assertSame('pl', session(CmsLocale::SESSION_KEY));
    }

    public function test_authenticated_user_can_switch_cms_locale(): void
    {
        $user = $this->adminUser();

        $this->actingAs($user)
            ->get('/admin/cms-locale/nl')
            ->assertRedirect();

        $this->assertSame('nl', session(CmsLocale::SESSION_KEY));
    }

    public function test_update_service_in_pl_creates_translation_and_keeps_english_title(): void
    {
        $user = $this->adminUser();
        $service = Service::query()->create([
            'title' => 'English Title',
            'slug' => 'english-title',
            'is_active' => true,
            'listing_type' => 1,
            'sort_order' => 0,
            'seeded' => false,
        ]);

        $this->actingAs($user);
        CmsLocale::set('pl');

        $this->put(route('admin.services.update', $service), [
            'title' => 'Polski tytuł',
            'slug' => 'polski-tytul',
            'description' => 'Opis PL',
        ])->assertRedirect(route('admin.services.index'));

        $service->refresh();
        $this->assertSame('English Title', $service->title);

        $translation = Translation::query()
            ->where('translatable_type', Service::class)
            ->where('translatable_id', $service->id)
            ->where('locale', 'pl')
            ->first();

        $this->assertNotNull($translation);
        $this->assertSame('Polski tytuł', $translation->fields['title']);
    }

    public function test_update_service_in_en_updates_base_columns(): void
    {
        $user = $this->adminUser();
        $service = Service::query()->create([
            'title' => 'Before',
            'slug' => 'before',
            'is_active' => true,
            'listing_type' => 1,
            'sort_order' => 0,
            'seeded' => false,
        ]);

        $this->actingAs($user);
        CmsLocale::set('en');

        $this->put(route('admin.services.update', $service), [
            'title' => 'After English',
            'slug' => 'after-english',
            'is_active' => '1',
            'listing_type' => '1',
            'sort_order' => '0',
        ])->assertRedirect(route('admin.services.index'));

        $service->refresh();
        $this->assertSame('After English', $service->title);
        $this->assertSame(0, Translation::query()->count());
    }
}