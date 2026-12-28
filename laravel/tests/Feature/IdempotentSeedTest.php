<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdempotentSeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_seeder_does_not_overwrite_admin_edits(): void
    {
        $this->seed(ServiceSeeder::class);
        $count = Service::query()->count();
        $this->assertGreaterThan(10, $count);

        $service = Service::query()->whereNotNull('source_key')->firstOrFail();
        $service->update(['title' => 'Edited by admin', 'seeded' => false]);

        $this->seed(ServiceSeeder::class);

        $this->assertSame($count, Service::query()->count());
        $this->assertSame('Edited by admin', $service->fresh()->title);
    }
}
