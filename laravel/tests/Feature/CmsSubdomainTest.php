<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsurePublicHost;
use App\Http\Middleware\ForceHttpsAndCanonicalHost;
use App\Http\Middleware\SecurityHeaders;
use App\Models\User;
use App\Support\Host;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CmsSubdomainTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'meowmatrix.cms_host' => 'cms.meowmatrix.eu',
            'meowmatrix.cms_url' => 'https://cms.meowmatrix.eu',
            'meowmatrix.site_url' => 'https://meowmatrix.eu',
            'meowmatrix.canonical_host' => 'meowmatrix.eu',
            'meowmatrix.force_https' => true,
        ]);
    }

    public function test_public_admin_paths_redirect_middleware_targets_cms(): void
    {
        $this->assertSame(
            'https://cms.meowmatrix.eu/login',
            Host::cmsUrl(Host::publicAdminPathToCmsPath('/admin/login'))
        );
        $this->assertSame(
            'https://cms.meowmatrix.eu/',
            Host::cmsUrl(Host::publicAdminPathToCmsPath('/admin'))
        );
    }

    public function test_ensure_public_host_bounces_site_paths_off_cms_host(): void
    {
        $middleware = new EnsurePublicHost;
        $request = Request::create('https://cms.meowmatrix.eu/blog/hello', 'GET');

        $response = $middleware->handle($request, fn () => response('ok'));

        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('https://meowmatrix.eu/blog/hello', $response->headers->get('Location'));
    }

    public function test_force_https_does_not_send_cms_host_to_apex(): void
    {
        $middleware = new ForceHttpsAndCanonicalHost;
        $request = Request::create('https://cms.meowmatrix.eu/login', 'GET');

        $response = $middleware->handle($request, fn () => response('ok'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('ok', $response->getContent());
    }

    public function test_force_https_canonicalizes_www_to_apex(): void
    {
        $middleware = new ForceHttpsAndCanonicalHost;
        $request = Request::create('https://www.meowmatrix.eu/services', 'GET');

        $response = $middleware->handle($request, fn () => response('ok'));

        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('https://meowmatrix.eu/services', $response->headers->get('Location'));
    }

    public function test_cms_responses_get_noindex_header(): void
    {
        $middleware = new SecurityHeaders;
        $request = Request::create('https://cms.meowmatrix.eu/login', 'GET');

        $response = $middleware->handle($request, fn () => response('ok'));

        $this->assertSame('noindex, nofollow, noarchive', $response->headers->get('X-Robots-Tag'));
    }

    public function test_single_host_admin_still_works_when_cms_host_empty(): void
    {
        config([
            'meowmatrix.cms_host' => '',
            'meowmatrix.site_url' => config('app.url'),
            'meowmatrix.force_https' => false,
        ]);

        $user = User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password-password'),
        ]);

        $this->get('/admin')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password-password',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }
}
