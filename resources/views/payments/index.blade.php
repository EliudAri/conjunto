@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-wallet2 text-indigo-600"></i>
                Cartera de Cobros
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestión de cobros del conjunto residencial</p>
        </div>
        @can('payments.create')
        <a href="{{ route('payments.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
            <i class="bi bi-plus-lg"></i>
            Nuevo Cobro
        </a>
        @endcan
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-4">
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                <i class="bi bi-cash"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Total Pendiente</div>
                <div class="text-lg font-bold text-gray-900">${{ number_format($totalPendiente, 2) }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Total Pagado</div>
                <div class="text-lg font-bold text-gray-900">${{ number_format($totalPagado, 2) }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600">
                <i class="bi bi-clock"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Pendientes</div>
                <div class="text-lg font-bold text-gray-900">{{ $pendientesCount }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Vencidos</div>
                <div class="text-lg font-bold text-gray-900">{{ $vencidosCount }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center text-cyan-600">
                <i class="bi bi-check2-all"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Pagados</div>
                <div class="text-lg font-bold text-gray-900">{{ $pagadosCount }}</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        @if($payments->count() > 0)
            {{-- Search --}}
            <div class="p-3 border-b border-gray-200 flex flex-col sm:flex-row gap-3 justify-between items-start sm:items-center">
                <div class="relative flex-1 max-w-md">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" placeholder="Buscar cobros..." id="searchPayments" class="w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
                <span class="text-xs text-gray-500">{{ $payments->count() }} cobro(s) encontrado(s)</span>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full" id="paymentsTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-file-text mr-1"></i>Concepto
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-currency-dollar mr-1"></i>Valor
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-calendar mr-1"></i>Vencimiento
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-house mr-1"></i>Propiedad
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-person mr-1"></i>Propietario
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-shield mr-1"></i>Estado
                            </th>
                            <th class="text-right px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($payments as $payment)
                            <tr class="payment-row hover:bg-gray-50 transition-colors" data-concepto="{{ strtolower($payment->concepto) }}">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gray-900 text-sm">{{ $payment->concepto }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">${{ number_format($payment->valor, 2) }}</div>
                                    @if($payment->valor_pagado > 0)
                                        <div class="text-xs text-gray-500">Pagado: ${{ number_format($payment->valor_pagado, 2) }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $payment->fecha_vencimiento->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $payment->property->direccion }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $payment->propietario->nombre_completo }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 text-[11px] font-medium {{ $payment->estado_color }} rounded">{{ $payment->estado_label }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('payments.show', $payment) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-colors" title="Ver detalles">
                                            <i class="bi bi-eye text-sm"></i>
                                        </a>
                                        @can('payments.edit')
                                        <a href="{{ route('payments.edit', $payment) }}" class="p-1.5 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded transition-colors" title="Editar">
                                            <i class="bi bi-pencil text-sm"></i>
                                        </a>
                                        @endcan
                                        @can('payments.destroy')
                                        <form action="{{ route('payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar este cobro?');">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Eliminar">
                                                <i class="bi bi-trash text-sm"></i>
                                            </button>
                                        </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-12 px-4">
                <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 text-2xl mx-auto mb-3">
                    <i class="bi bi-wallet2"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">No hay cobros registrados</h3>
                <p class="text-sm text-gray-500 mb-4">No se encontraron cobros en el sistema.</p>
                @can('payments.create')
                <a href="{{ route('payments.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-plus-lg"></i>
                    Crear Primer Cobro
                </a>
                @endcan
            </div>
        @endif
    </div>
</div>

<script>
    const searchPayments = document.getElementById('searchPayments');
    if (searchPayments) {
        searchPayments.addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('.payment-row');
            
            rows.forEach(row => {
                const concepto = row.getAttribute('data-concepto');
                if (concepto.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
</script>
@endsection
