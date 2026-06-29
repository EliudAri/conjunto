@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">

    <x-flash-messages />

    <x-page-header
        title="Gestión de Propietarios"
        subtitle="Administra los propietarios del conjunto"
        icon="bi-people"
        :actionRoute="route('propietarios.create')"
        actionLabel="Nuevo Propietario"
    />

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-4">
        <x-stat-card icon="bi-people" label="Total" :value="$propietarios->count()" color="indigo" />
        <x-stat-card icon="bi-building" label="Torres" :value="$propietarios->where('property.tipo', 'torre')->count()" color="cyan" />
        <x-stat-card icon="bi-house" label="Casas" :value="$propietarios->where('property.tipo', 'casa')->count()" color="emerald" />
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        @if($propietarios->count() > 0)
            <x-table-search placeholder="Buscar propietarios..." id="searchPropietarios" :count="$propietarios->count()" countLabel="propietario(s) encontrado(s)" />

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full" id="propietariosTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-person mr-1"></i>Nombre
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-telephone mr-1"></i>Teléfono
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-envelope mr-1"></i>Correo
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-building mr-1"></i>Propiedad
                            </th>
                            <th class="text-right px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($propietarios as $propietario)
                            <tr class="propietario-row hover:bg-gray-50 transition-colors" data-propietario-name="{{ strtolower($propietario->nombre_completo) }}" data-propietario-email="{{ strtolower($propietario->correo) }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 text-sm">{{ $propietario->nombre_completo }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $propietario->telefono }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $propietario->correo }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        @if($propietario->property)
                                            <span class="px-2 py-0.5 text-[11px] font-medium {{ $propietario->property->tipo === 'torre' ? 'bg-cyan-100 text-cyan-700' : 'bg-emerald-100 text-emerald-700' }} rounded">{{ $propietario->property->direccion }}</span>
                                        @else
                                            <span class="px-2 py-0.5 text-[11px] font-medium bg-gray-100 text-gray-700 rounded">Sin propiedad asignada</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <x-table-actions
                                        :showRoute="route('propietarios.show', $propietario)"
                                        :editRoute="route('propietarios.edit', $propietario)"
                                        :deleteRoute="route('propietarios.destroy', $propietario)"
                                        deleteConfirmMessage="¿Está seguro de eliminar este propietario? Esta acción no se puede deshacer."
                                    />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state
                icon="bi-people-slash"
                title="No hay propietarios registrados"
                description="Comienza registrando tu primer propietario para gestionar el conjunto."
                :actionRoute="route('propietarios.create')"
                actionLabel="Crear Propietario"
            />
        @endif
    </div>
</div>

<script src="{{ asset('js/table-search.js') }}"></script>
<script>
    initTableSearch('searchPropietarios', '.propietario-row', ['data-propietario-name', 'data-propietario-email']);
</script>
@endsection
