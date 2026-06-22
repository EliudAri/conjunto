<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'torre',
        'apartamento',
        'casa_numero',
    ];

    protected $casts = [
        'tipo' => 'string',
    ];

    public function propietarios(): HasMany
    {
        return $this->hasMany(Propietario::class);
    }

    public function getDireccionAttribute(): string
    {
        if ($this->tipo === 'torre') {
            return "Torre {$this->torre} - Apto {$this->apartamento}";
        } else {
            return "Casa #{$this->casa_numero}";
        }
    }
}
