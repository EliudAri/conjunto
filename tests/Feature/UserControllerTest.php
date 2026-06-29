<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'usuarios.index',
            'usuarios.edit',
            'usuarios.update',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->syncPermissions($permissions);

        $this->admin = User::factory()->create(['password_reset_required' => false]);
        $this->admin->assignRole('admin');
    }

    public function test_index_displays_users(): void
    {
        User::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('usuarios.index'));

        $response->assertStatus(200);
    }

    public function test_edit_form_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('usuarios.edit', $user));

        $response->assertStatus(200);
    }

    public function test_user_can_be_updated(): void
    {
        $user = User::factory()->create();
        $editorRole = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);

        $response = $this->actingAs($this->admin)->put(route('usuarios.update', $user), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'roles' => ['editor'],
        ]);

        $response->assertRedirect(route('usuarios.index'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
        $user->refresh();
        $this->assertTrue($user->hasRole('editor'));
    }

    public function test_update_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin)->put(route('usuarios.update', $user), []);

        $response->assertSessionHasErrors(['name', 'email']);
    }

    public function test_update_validates_unique_email(): void
    {
        $existingUser = User::factory()->create(['email' => 'taken@example.com']);
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin)->put(route('usuarios.update', $user), [
            'name' => 'Test',
            'email' => 'taken@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_user_can_update_own_email(): void
    {
        $user = User::factory()->create(['email' => 'myemail@example.com']);

        $response = $this->actingAs($this->admin)->put(route('usuarios.update', $user), [
            'name' => 'Same User',
            'email' => 'myemail@example.com',
            'roles' => [],
        ]);

        $response->assertRedirect(route('usuarios.index'));
    }

    public function test_unauthorized_user_cannot_access_index(): void
    {
        $user = User::factory()->create(['password_reset_required' => false]);

        $response = $this->actingAs($user)->get(route('usuarios.index'));

        $response->assertStatus(403);
    }
}
