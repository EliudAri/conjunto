@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">

    <x-flash-messages />

    <x-page-header
        title="Gestión de Roles"
        subtitle="Administra los roles y permisos del sistema"
        icon="bi-shield-lock"
        :actionRoute="route('roles.create')"
        actionLabel="Nuevo Rol"
    />

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-4">
        <x-stat-card icon="bi-shield-lock" label="Roles" :value="$roles->count()" color="indigo" />
        <x-stat-card icon="bi-key" label="Permisos" :value="$roles->sum(function($role) { return $role->permissions->count(); })" color="cyan" />
        <x-stat-card icon="bi-people" label="Usuarios" :value="\App\Models\User::count()" color="emerald" />
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        @if($roles->count() > 0)
            <x-table-search placeholder="Buscar roles..." id="searchRoles" :count="$roles->count()" countLabel="rol(es) encontrado(s)" />

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full" id="rolesTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-tag mr-1"></i>Nombre
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-key mr-1"></i>Permisos
                            </th>
                            <th class="text-right px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($roles as $role)
                            <tr class="role-row hover:bg-gray-50 transition-colors" data-role-name="{{ strtolower($role->name) }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm">
                                            <i class="bi bi-shield-fill"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 text-sm">{{ $role->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $role->permissions->count() }} permiso(s)</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if($role->permissions->count() > 0)
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($role->permissions->take(4) as $permission)
                                                <span class="px-2 py-0.5 text-[11px] font-medium bg-gray-100 text-gray-700 rounded">{{ $permission->name }}</span>
                                            @endforeach
                                            @if($role->permissions->count() > 4)
                                                <span class="px-2 py-0.5 text-[11px] font-medium bg-indigo-600 text-white rounded">+{{ $role->permissions->count() - 4 }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Sin permisos</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <x-table-actions
                                        :showRoute="route('roles.show', $role)"
                                        :editRoute="route('roles.edit', $role)"
                                        :deleteRoute="route('roles.destroy', $role)"
                                        deleteConfirmMessage="¿Estás seguro de eliminar este rol? Esta acción no se puede deshacer."
                                    />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state
                icon="bi-shield-slash"
                title="No hay roles creados"
                description="Comienza creando tu primer rol para gestionar los permisos del sistema."
                :actionRoute="route('roles.create')"
                actionLabel="Crear Rol"
            />
        @endif
    </div>
</div>

<script src="{{ asset('js/table-search.js') }}"></script>
<script>
    initTableSearch('searchRoles', '.role-row', ['data-role-name']);
</script>
@endsection
