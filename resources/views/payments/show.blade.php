@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-eye text-indigo-600"></i>
                Detalles del Cobro
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Información detallada del cobro</p>
        </div>
        <a href="{{ route('payments.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Details Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-4">
        <div class="p-4 border-b border-gray-200 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center text-2xl text-indigo-600">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $payment->concepto }}</h2>
                    <p class="text-sm text-gray-500">ID: #{{ $payment->id }}</p>
                </div>
            </div>
            <span class="px-3 py-1 text-sm font-medium {{ $payment->estado_color }} rounded">{{ $payment->estado_label }}</span>
        </div>
        
        <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Valor Total</div>
                <div class="text-lg font-bold text-gray-900">${{ number_format($payment->valor, 2) }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Valor Pagado</div>
                <div class="text-lg font-bold text-gray-900">${{ number_format($payment->valor_pagado, 2) }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Saldo Pendiente</div>
                <div class="text-lg font-bold text-gray-900">${{ number_format($payment->saldo_pendiente, 2) }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Fecha de Vencimiento</div>
                <div class="text-lg font-bold text-gray-900">{{ $payment->fecha_vencimiento->format('d/m/Y') }}</div>
            </div>
            @if($payment->fecha_pago)
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Fecha de Pago</div>
                <div class="text-lg font-bold text-gray-900">{{ $payment->fecha_pago->format('d/m/Y') }}</div>
            </div>
            @endif
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Fecha de Registro</div>
                <div class="text-lg font-bold text-gray-900">{{ $payment->created_at->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <div class="p-4 border-t border-gray-200 flex gap-2 justify-end">
            @can('payments.edit')
            <a href="{{ route('payments.edit', $payment) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition-colors">
                <i class="bi bi-pencil"></i>
                Editar
            </a>
            @endcan
        </div>
    </div>

    {{-- Property Information Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-4">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
                <i class="bi bi-house text-indigo-600"></i>
                Información de la Propiedad
            </h3>
        </div>
        
        <div class="p-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-cyan-100 flex items-center justify-center text-xl text-cyan-600">
                    <i class="bi bi-house-fill"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">{{ $payment->property->direccion }}</div>
                    <div class="text-sm text-gray-500">ID: #{{ $payment->property->id }}</div>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('propiedades.show', $payment->property) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg hover:bg-indigo-200 transition-colors">
                    <i class="bi bi-eye"></i>
                    Ver detalles de la propiedad
                </a>
            </div>
        </div>
    </div>

    {{-- Propietario Information Card --}}
    @if($payment->propietario)
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
                <i class="bi bi-person text-indigo-600"></i>
                Información del Propietario
            </h3>
        </div>
        
        <div class="p-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center text-xl text-emerald-600">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">{{ $payment->propietario->nombre_completo }}</div>
                    <div class="text-sm text-gray-500">{{ $payment->propietario->correo }}</div>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('propietarios.show', $payment->propietario) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg hover:bg-indigo-200 transition-colors">
                    <i class="bi bi-eye"></i>
                    Ver detalles del propietario
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
