<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class RoleControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'roles.index',
            'roles.create',
            'roles.store',
            'roles.show',
            'roles.edit',
            'roles.update',
            'roles.destroy',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->syncPermissions($permissions);

        $this->admin = User::factory()->create(['password_reset_required' => false]);
        $this->admin->assignRole('admin');
    }

    public function test_index_displays_roles(): void
    {
        $response = $this->actingAs($this->admin)->get(route('roles.index'));

        $response->assertStatus(200);
    }

    public function test_create_form_is_displayed(): void
    {
        $response = $this->actingAs($this->admin)->get(route('roles.create'));

        $response->assertStatus(200);
    }

    public function test_role_can_be_stored(): void
    {
        Permission::firstOrCreate(['name' => 'test.permission', 'guard_name' => 'web']);

        $response = $this->actingAs($this->admin)->post(route('roles.store'), [
            'name' => 'new-role',
            'permissions' => ['test.permission'],
        ]);

        $response->assertRedirect(route('roles.index'));
        $this->assertDatabaseHas('roles', ['name' => 'new-role']);

        $role = Role::findByName('new-role', 'web');
        $this->assertTrue($role->hasPermissionTo('test.permission'));
    }

    public function test_store_validates_unique_role_name(): void
    {
        Role::firstOrCreate(['name' => 'existing', 'guard_name' => 'web']);

        $response = $this->actingAs($this->admin)->post(route('roles.store'), [
            'name' => 'existing',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_store_validates_name_is_required(): void
    {
        $response = $this->actingAs($this->admin)->post(route('roles.store'), []);

        $response->assertSessionHasErrors('name');
    }

    public function test_show_displays_role(): void
    {
        $role = Role::firstOrCreate(['name' => 'viewer', 'guard_name' => 'web']);

        $response = $this->actingAs($this->admin)->get(route('roles.show', $role));

        $response->assertStatus(200);
    }

    public function test_edit_form_is_displayed(): void
    {
        $role = Role::firstOrCreate(['name' => 'viewer', 'guard_name' => 'web']);

        $response = $this->actingAs($this->admin)->get(route('roles.edit', $role));

        $response->assertStatus(200);
    }

    public function test_role_can_be_updated(): void
    {
        $role = Role::firstOrCreate(['name' => 'old-name', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'some.perm', 'guard_name' => 'web']);

        $response = $this->actingAs($this->admin)->put(route('roles.update', $role), [
            'name' => 'updated-name',
            'permissions' => ['some.perm'],
        ]);

        $response->assertRedirect(route('roles.index'));
        $this->assertDatabaseHas('roles', ['id' => $role->id, 'name' => 'updated-name']);
    }

    public function test_role_can_be_deleted_when_not_assigned(): void
    {
        $role = Role::firstOrCreate(['name' => 'deletable', 'guard_name' => 'web']);

        $response = $this->actingAs($this->admin)->delete(route('roles.destroy', $role->id));

        $response->assertRedirect(route('roles.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_role_cannot_be_deleted_when_assigned_to_users(): void
    {
        $role = Role::firstOrCreate(['name' => 'in-use', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($role);

        $response = $this->actingAs($this->admin)->delete(route('roles.destroy', $role->id));

        $response->assertRedirect(route('roles.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['id' => $role->id]);
    }

    public function test_unauthorized_user_cannot_access_index(): void
    {
        $user = User::factory()->create(['password_reset_required' => false]);

        $response = $this->actingAs($user)->get(route('roles.index'));

        $response->assertStatus(403);
    }
}
