<?php

namespace Tests\Feature;

use App\Models\Propietario;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PropietarioControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'propietarios.index',
            'propietarios.create',
            'propietarios.store',
            'propietarios.show',
            'propietarios.edit',
            'propietarios.update',
            'propietarios.destroy',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        Role::firstOrCreate(['name' => 'propietario', 'guard_name' => 'web']);

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->syncPermissions($permissions);

        $this->user = User::factory()->create(['password_reset_required' => false]);
        $this->user->assignRole('admin');
    }

    public function test_index_displays_propietarios(): void
    {
        Propietario::factory()->count(2)->create();

        $response = $this->actingAs($this->user)->get(route('propietarios.index'));

        $response->assertStatus(200);
    }

    public function test_create_form_is_displayed(): void
    {
        $response = $this->actingAs($this->user)->get(route('propietarios.create'));

        $response->assertStatus(200);
    }

    public function test_propietario_can_be_stored_with_torre_property(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->user)->post(route('propietarios.store'), [
            'email' => 'owner@example.com',
            'nombres' => 'Juan',
            'apellidos' => 'Pérez',
            'telefono' => '3001234567',
            'correo' => 'juan@example.com',
            'tipo' => 'torre',
            'torre' => 'B',
            'apartamento' => '201',
        ]);

        $response->assertRedirect(route('propietarios.index'));
        $this->assertDatabaseHas('propietarios', [
            'nombres' => 'Juan',
            'apellidos' => 'Pérez',
            'correo' => 'juan@example.com',
        ]);
        $this->assertDatabaseHas('users', ['email' => 'owner@example.com']);
        $this->assertDatabaseHas('properties', [
            'tipo' => 'torre',
            'torre' => 'B',
            'apartamento' => '201',
        ]);
    }

    public function test_propietario_can_be_stored_with_casa_property(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->user)->post(route('propietarios.store'), [
            'email' => 'owner2@example.com',
            'nombres' => 'María',
            'apellidos' => 'López',
            'telefono' => '3009876543',
            'correo' => 'maria@example.com',
            'tipo' => 'casa',
            'casa_numero' => '10',
        ]);

        $response->assertRedirect(route('propietarios.index'));
        $this->assertDatabaseHas('properties', [
            'tipo' => 'casa',
            'casa_numero' => '10',
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->actingAs($this->user)->post(route('propietarios.store'), []);

        $response->assertSessionHasErrors(['email', 'nombres', 'apellidos', 'telefono', 'correo', 'tipo']);
    }

    public function test_store_validates_unique_email(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->actingAs($this->user)->post(route('propietarios.store'), [
            'email' => 'existing@example.com',
            'nombres' => 'Test',
            'apellidos' => 'User',
            'telefono' => '3001234567',
            'correo' => 'test@example.com',
            'tipo' => 'casa',
            'casa_numero' => '1',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_show_displays_propietario(): void
    {
        $propietario = Propietario::factory()->create();

        $response = $this->actingAs($this->user)->get(route('propietarios.show', $propietario));

        $response->assertStatus(200);
    }

    public function test_edit_form_is_displayed(): void
    {
        $propietario = Propietario::factory()->create();

        $response = $this->actingAs($this->user)->get(route('propietarios.edit', $propietario));

        $response->assertStatus(200);
    }

    public function test_propietario_can_be_updated(): void
    {
        $propietario = Propietario::factory()->create();

        $response = $this->actingAs($this->user)->put(route('propietarios.update', $propietario), [
            'nombres' => 'Updated',
            'apellidos' => 'Name',
            'telefono' => '3009999999',
            'correo' => $propietario->correo,
            'property_id' => $propietario->property_id,
        ]);

        $response->assertRedirect(route('propietarios.index'));
        $this->assertDatabaseHas('propietarios', [
            'id' => $propietario->id,
            'nombres' => 'Updated',
            'apellidos' => 'Name',
        ]);
    }

    public function test_propietario_can_be_deleted(): void
    {
        $propietario = Propietario::factory()->create();

        $response = $this->actingAs($this->user)->delete(route('propietarios.destroy', $propietario));

        $response->assertRedirect(route('propietarios.index'));
        $this->assertDatabaseMissing('propietarios', ['id' => $propietario->id]);
    }

    public function test_unauthorized_user_cannot_access_index(): void
    {
        $user = User::factory()->create(['password_reset_required' => false]);

        $response = $this->actingAs($user)->get(route('propietarios.index'));

        $response->assertStatus(403);
    }
}
