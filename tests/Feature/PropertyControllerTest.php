<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PropertyControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'properties.index',
            'properties.create',
            'properties.store',
            'properties.show',
            'properties.edit',
            'properties.update',
            'properties.destroy',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->syncPermissions($permissions);

        $this->user = User::factory()->create(['password_reset_required' => false]);
        $this->user->assignRole('admin');
    }

    public function test_index_displays_properties(): void
    {
        Property::factory()->count(3)->create();

        $response = $this->actingAs($this->user)->get(route('properties.index'));

        $response->assertStatus(200);
    }

    public function test_create_form_is_displayed(): void
    {
        $response = $this->actingAs($this->user)->get(route('properties.create'));

        $response->assertStatus(200);
    }

    public function test_torre_property_can_be_stored(): void
    {
        $response = $this->actingAs($this->user)->post(route('properties.store'), [
            'tipo' => 'torre',
            'torre' => 'A',
            'apartamento' => '101',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertDatabaseHas('properties', [
            'tipo' => 'torre',
            'torre' => 'A',
            'apartamento' => '101',
        ]);
    }

    public function test_casa_property_can_be_stored(): void
    {
        $response = $this->actingAs($this->user)->post(route('properties.store'), [
            'tipo' => 'casa',
            'casa_numero' => '42',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertDatabaseHas('properties', [
            'tipo' => 'casa',
            'casa_numero' => '42',
        ]);
    }

    public function test_store_validates_tipo_is_required(): void
    {
        $response = $this->actingAs($this->user)->post(route('properties.store'), [
            'torre' => 'A',
            'apartamento' => '101',
        ]);

        $response->assertSessionHasErrors('tipo');
    }

    public function test_store_validates_tipo_must_be_torre_or_casa(): void
    {
        $response = $this->actingAs($this->user)->post(route('properties.store'), [
            'tipo' => 'invalid',
        ]);

        $response->assertSessionHasErrors('tipo');
    }

    public function test_show_displays_property(): void
    {
        $property = Property::factory()->create();

        $response = $this->actingAs($this->user)->get(route('properties.show', $property));

        $response->assertStatus(200);
    }

    public function test_edit_form_is_displayed(): void
    {
        $property = Property::factory()->create();

        $response = $this->actingAs($this->user)->get(route('properties.edit', $property));

        $response->assertStatus(200);
    }

    public function test_property_can_be_updated(): void
    {
        $property = Property::factory()->torre()->create();

        $response = $this->actingAs($this->user)->put(route('properties.update', $property), [
            'tipo' => 'casa',
            'casa_numero' => '99',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'tipo' => 'casa',
            'casa_numero' => '99',
        ]);
    }

    public function test_property_can_be_deleted(): void
    {
        $property = Property::factory()->create();

        $response = $this->actingAs($this->user)->delete(route('properties.destroy', $property));

        $response->assertRedirect(route('properties.index'));
        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
    }

    public function test_unauthorized_user_cannot_access_index(): void
    {
        $user = User::factory()->create(['password_reset_required' => false]);

        $response = $this->actingAs($user)->get(route('properties.index'));

        $response->assertStatus(403);
    }
}
