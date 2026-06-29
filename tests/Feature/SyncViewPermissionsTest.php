<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SyncViewPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_permissions_for_named_routes(): void
    {
        $this->artisan('permissions:sync-views')
            ->expectsOutput('Permisos sincronizados.')
            ->assertExitCode(0);

        $this->assertTrue(Permission::where('name', 'login')->exists());
        $this->assertTrue(Permission::where('name', 'dashboard')->exists());
    }

    public function test_command_does_not_duplicate_existing_permissions(): void
    {
        Permission::firstOrCreate(['name' => 'dashboard', 'guard_name' => 'web']);

        $this->artisan('permissions:sync-views')->assertExitCode(0);

        $count = Permission::where('name', 'dashboard')->count();
        $this->assertEquals(1, $count);
    }

    public function test_command_uses_web_guard(): void
    {
        $this->artisan('permissions:sync-views')->assertExitCode(0);

        $permission = Permission::where('name', 'dashboard')->first();
        $this->assertNotNull($permission);
        $this->assertEquals('web', $permission->guard_name);
    }
}
