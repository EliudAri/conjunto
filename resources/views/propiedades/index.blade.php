@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">

    <x-flash-messages />

    <x-page-header
        title="Gestión de Propiedades"
        subtitle="Administra las propiedades del conjunto"
        icon="bi-building"
        :actionRoute="route('propiedades.create')"
        actionLabel="Nueva Propiedad"
    />

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-4">
        <x-stat-card icon="bi-building" label="Total" :value="$propiedades->count()" color="indigo" />
        <x-stat-card icon="bi-building-exclamation" label="Torres" :value="$propiedades->where('tipo', 'torre')->count()" color="cyan" />
        <x-stat-card icon="bi-house" label="Casas" :value="$propiedades->where('tipo', 'casa')->count()" color="emerald" />
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        @if($propiedades->count() > 0)
            <x-table-search placeholder="Buscar propiedades..." id="searchProperties" :count="$propiedades->count()" countLabel="propiedad(es) encontrada(s)" />

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full" id="propiedadesTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-tag mr-1"></i>Tipo
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-geo-alt mr-1"></i>Dirección
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-people mr-1"></i>Propietarios
                            </th>
                            <th class="text-right px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($propiedades as $property)
                            <tr class="property-row hover:bg-gray-50 transition-colors" data-property-address="{{ strtolower($property->direccion) }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg {{ $property->tipo === 'torre' ? 'bg-cyan-100 text-cyan-600' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center text-sm">
                                            <i class="bi bi-{{ $property->tipo === 'torre' ? 'building' : 'house' }}"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 text-sm">{{ ucfirst($property->tipo) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $property->direccion }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-2 py-0.5 text-[11px] font-medium bg-indigo-100 text-indigo-700 rounded">{{ $property->propietarios->count() }}</span>
                                        <span class="text-xs text-gray-500">propietario(s)</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <x-table-actions
                                        :showRoute="route('propiedades.show', $property)"
                                        :editRoute="route('propiedades.edit', $property)"
                                        :deleteRoute="route('propiedades.destroy', $property)"
                                        deleteConfirmMessage="¿Está seguro de eliminar esta propiedad? Esta acción no se puede deshacer."
                                    />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state
                icon="bi-building-slash"
                title="No hay propiedades creadas"
                description="Comienza creando tu primera propiedad para gestionar el conjunto."
                :actionRoute="route('propiedades.create')"
                actionLabel="Crear Propiedad"
            />
        @endif
    </div>
</div>

<script src="{{ asset('js/table-search.js') }}"></script>
<script>
    initTableSearch('searchProperties', '.property-row', ['data-property-address']);
</script>
@endsection
