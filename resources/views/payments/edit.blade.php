@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-pencil text-indigo-600"></i>
                Editar Cobro
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Editar información del cobro</p>
        </div>
        <a href="{{ route('payments.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('payments.update', $payment) }}">
            @csrf
            @method('PUT')

            <div class="p-4 border-b border-gray-200">
                <label for="concepto" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-file-text mr-1"></i>Concepto
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('concepto') border-red-500 @enderror" id="concepto" name="concepto" value="{{ old('concepto', $payment->concepto) }}" placeholder="Ej: Cuota de administración mensual" required>
                @error('concepto')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Descripción del cobro (obligatorio)</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="valor" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-currency-dollar mr-1"></i>Valor Total
                </label>
                <input type="number" step="0.01" min="0.01" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('valor') border-red-500 @enderror" id="valor" name="valor" value="{{ old('valor', $payment->valor) }}" placeholder="Ej: 150.00" required>
                @error('valor')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Valor total del cobro (debe ser mayor que cero)</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="valor_pagado" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-currency-dollar mr-1"></i>Valor Pagado
                </label>
                <input type="number" step="0.01" min="0" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('valor_pagado') border-red-500 @enderror" id="valor_pagado" name="valor_pagado" value="{{ old('valor_pagado', $payment->valor_pagado) }}" placeholder="Ej: 50.00">
                @error('valor_pagado')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Monto ya pagado (opcional)</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="fecha_vencimiento" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-calendar mr-1"></i>Fecha de Vencimiento
                </label>
                <input type="date" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('fecha_vencimiento') border-red-500 @enderror" id="fecha_vencimiento" name="fecha_vencimiento" value="{{ old('fecha_vencimiento', $payment->fecha_vencimiento->format('Y-m-d')) }}" required>
                @error('fecha_vencimiento')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Fecha límite de pago (obligatoria)</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-shield mr-1"></i>Estado
                </label>
                <select class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('estado') border-red-500 @enderror" id="estado" name="estado" required>
                    <option value="pendiente" {{ old('estado', $payment->estado->value) === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="parcial" {{ old('estado', $payment->estado->value) === 'parcial' ? 'selected' : '' }}>Parcial</option>
                    <option value="pagado" {{ old('estado', $payment->estado->value) === 'pagado' ? 'selected' : '' }}>Pagado</option>
                    <option value="vencido" {{ old('estado', $payment->estado->value) === 'vencido' ? 'selected' : '' }}>Vencido</option>
                    <option value="anulado" {{ old('estado', $payment->estado->value) === 'anulado' ? 'selected' : '' }}>Anulado</option>
                </select>
                @error('estado')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Estado actual del cobro</div>
            </div>

            <div class="p-4 flex gap-2 justify-end">
                <a href="{{ route('payments.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="bi bi-x-circle"></i>
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-check-circle"></i>
                    Actualizar Cobro
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
