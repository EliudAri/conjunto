<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'concepto',
        'valor',
        'valor_pagado',
        'fecha_vencimiento',
        'fecha_pago',
        'estado',
        'property_id',
        'propietario_id',
        'genera_interes',
        'tipo_interes',
        'valor_interes',
        'interes_acumulado',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'valor_pagado' => 'decimal:2',
        'fecha_vencimiento' => 'date',
        'fecha_pago' => 'date',
        'estado' => PaymentStatus::class,
        'genera_interes' => 'boolean',
        'valor_interes' => 'decimal:2',
        'interes_acumulado' => 'decimal:2',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function propietario(): BelongsTo
    {
        return $this->belongsTo(Propietario::class, 'propietario_id');
    }

    public function getEstadoLabelAttribute(): string
    {
        return $this->estado->getLabel();
    }

    public function getEstadoColorAttribute(): string
    {
        return $this->estado->getColor();
    }

    public function getSaldoPendienteAttribute(): float
    {
        return $this->valor - $this->valor_pagado;
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', PaymentStatus::PENDIENTE);
    }

    public function scopeVencidos($query)
    {
        return $query->where('estado', PaymentStatus::VENCIDO)
            ->orWhere(function ($q) {
                $q->where('estado', PaymentStatus::PENDIENTE)
                    ->where('fecha_vencimiento', '<', now());
            });
    }

    public function scopePagados($query)
    {
        return $query->where('estado', PaymentStatus::PAGADO);
    }

    public function calcularInteresMora(): float
    {
        if (!$this->genera_interes || $this->estado === PaymentStatus::PAGADO) {
            return 0;
        }

        if ($this->fecha_vencimiento >= now()) {
            return 0;
        }

        $diasMora = now()->diffInDays($this->fecha_vencimiento);
        
        if ($this->tipo_interes === 'monto') {
            return $this->valor_interes * $diasMora;
        } elseif ($this->tipo_interes === 'porcentaje') {
            return ($this->valor * ($this->valor_interes / 100)) * $diasMora;
        }

        return 0;
    }

    public function aplicarInteres(): void
    {
        if ($this->genera_interes && $this->estado !== PaymentStatus::PAGADO && $this->fecha_vencimiento < now()) {
            $interes = $this->calcularInteresMora();
            $this->interes_acumulado = $interes;
            $this->save();
        }
    }
}
