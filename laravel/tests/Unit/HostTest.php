<?php

namespace Tests\Unit;

use App\Support\Host;
use Illuminate\Http\Request;
use Tests\TestCase;

class HostTest extends TestCase
{
    public function test_maps_public_admin_paths_to_cms_root_paths(): void
    {
        $this->assertSame('/', Host::publicAdminPathToCmsPath('/admin'));
        $this->assertSame('/', Host::publicAdminPathToCmsPath('/admin/'));
        $this->assertSame('/login', Host::publicAdminPathToCmsPath('/admin/login'));
        $this->assertSame('/services/1/edit', Host::publicAdminPathToCmsPath('/admin/services/1/edit'));
    }

    public function test_detects_cms_request_when_host_configured(): void
    {
        config([
            'meowmatrix.cms_host' => 'cms.meowmatrix.eu',
            'meowmatrix.cms_url' => 'https://cms.meowmatrix.eu',
        ]);

        $cms = Request::create('https://cms.meowmatrix.eu/login', 'GET');
        $site = Request::create('https://meowmatrix.eu/admin/login', 'GET');

        $this->assertTrue(Host::isCmsRequest($cms));
        $this->assertFalse(Host::isCmsRequest($site));
        $this->assertSame('https://cms.meowmatrix.eu/login', Host::cmsUrl('/login'));
    }
}
