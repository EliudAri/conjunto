<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDIENTE = 'pendiente';
    case PARCIAL = 'parcial';
    case PAGADO = 'pagado';
    case VENCIDO = 'vencido';
    case ANULADO = 'anulado';

    public function getLabel(): string
    {
        return match($this) {
            self::PENDIENTE => 'Pendiente',
            self::PARCIAL => 'Parcial',
            self::PAGADO => 'Pagado',
            self::VENCIDO => 'Vencido',
            self::ANULADO => 'Anulado',
        };
    }

    public function getColor(): string
    {
        return match($this) {
            self::PENDIENTE => 'bg-yellow-100 text-yellow-700',
            self::PARCIAL => 'bg-blue-100 text-blue-700',
            self::PAGADO => 'bg-emerald-100 text-emerald-700',
            self::VENCIDO => 'bg-red-100 text-red-700',
            self::ANULADO => 'bg-gray-100 text-gray-700',
        };
    }
}
