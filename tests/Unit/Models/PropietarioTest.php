<?php

namespace Tests\Unit\Models;

use App\Models\Property;
use App\Models\Propietario;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropietarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_fillable_attributes(): void
    {
        $propietario = new Propietario;

        $this->assertEquals(
            ['user_id', 'nombres', 'apellidos', 'telefono', 'correo', 'property_id'],
            $propietario->getFillable()
        );
    }

    public function test_casts_property_id_as_integer(): void
    {
        $propietario = Propietario::factory()->create();

        $this->assertIsInt($propietario->property_id);
    }

    public function test_nombre_completo_attribute(): void
    {
        $propietario = Propietario::factory()->create([
            'nombres' => 'Juan',
            'apellidos' => 'Pérez',
        ]);

        $this->assertEquals('Juan Pérez', $propietario->nombre_completo);
    }

    public function test_property_relationship(): void
    {
        $property = Property::factory()->create();
        $propietario = Propietario::factory()->create(['property_id' => $property->id]);

        $this->assertTrue($propietario->property->is($property));
        $this->assertInstanceOf(BelongsTo::class, $propietario->property());
    }

    public function test_user_relationship(): void
    {
        $user = User::factory()->create();
        $propietario = Propietario::factory()->create(['user_id' => $user->id]);

        $this->assertTrue($propietario->user->is($user));
        $this->assertInstanceOf(BelongsTo::class, $propietario->user());
    }

    public function test_table_name(): void
    {
        $propietario = new Propietario;

        $this->assertEquals('propietarios', $propietario->getTable());
    }

    public function test_propietario_can_be_created_via_factory(): void
    {
        $propietario = Propietario::factory()->create();

        $this->assertDatabaseHas('propietarios', ['id' => $propietario->id]);
    }
}
