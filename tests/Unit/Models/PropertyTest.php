<?php

namespace Tests\Unit\Models;

use App\Models\Property;
use App\Models\Propietario;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyTest extends TestCase
{
    use RefreshDatabase;

    public function test_fillable_attributes(): void
    {
        $property = new Property;

        $this->assertEquals(['tipo', 'torre', 'apartamento', 'casa_numero'], $property->getFillable());
    }

    public function test_casts_tipo_as_string(): void
    {
        $property = Property::factory()->torre()->create();

        $this->assertIsString($property->tipo);
    }

    public function test_direccion_attribute_for_torre(): void
    {
        $property = Property::factory()->create([
            'tipo' => 'torre',
            'torre' => 'A',
            'apartamento' => '301',
        ]);

        $this->assertEquals('Torre A - Apto 301', $property->direccion);
    }

    public function test_direccion_attribute_for_casa(): void
    {
        $property = Property::factory()->create([
            'tipo' => 'casa',
            'casa_numero' => '15',
        ]);

        $this->assertEquals('Casa #15', $property->direccion);
    }

    public function test_propietarios_relationship(): void
    {
        $property = Property::factory()->create();
        $propietario = Propietario::factory()->create(['property_id' => $property->id]);

        $this->assertTrue($property->propietarios->contains($propietario));
        $this->assertInstanceOf(HasMany::class, $property->propietarios());
    }

    public function test_property_can_be_created_via_factory(): void
    {
        $property = Property::factory()->create();

        $this->assertDatabaseHas('properties', ['id' => $property->id]);
    }
}
