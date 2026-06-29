@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 rounded-lg p-3 flex items-center gap-2">
            <i class="bi bi-check-circle text-emerald-600"></i>
            <span class="text-sm text-emerald-700">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-3 flex items-center gap-2">
            <i class="bi bi-exclamation-circle text-red-600"></i>
            <span class="text-sm text-red-700">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-shield-lock text-indigo-600"></i>
                Gestión de Roles
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Administra los roles y permisos del sistema</p>
        </div>
        <a href="{{ route('roles.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
            <i class="bi bi-plus-lg"></i>
            Nuevo Rol
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-4">
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                <i class="bi bi-shield-lock"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Roles</div>
                <div class="text-lg font-bold text-gray-900">{{ $roles->count() }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center text-cyan-600">
                <i class="bi bi-key"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Permisos</div>
                <div class="text-lg font-bold text-gray-900">{{ $roles->sum(function($role) { return $role->permissions->count(); }) }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Usuarios</div>
                <div class="text-lg font-bold text-gray-900">{{ \App\Models\User::count() }}</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        @if($roles->count() > 0)
            {{-- Search --}}
            <div class="p-3 border-b border-gray-200 flex flex-col sm:flex-row gap-3 justify-between items-start sm:items-center">
                <div class="relative flex-1 max-w-md">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" placeholder="Buscar roles..." id="searchRoles" class="w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
                <span class="text-xs text-gray-500">{{ $roles->count() }} rol(es) encontrado(s)</span>
            </div>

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
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('roles.show', $role) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-colors" title="Ver detalles">
                                            <i class="bi bi-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('roles.edit', $role) }}" class="p-1.5 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded transition-colors" title="Editar">
                                            <i class="bi bi-pencil text-sm"></i>
                                        </a>
                                        <form action="{{ route('roles.destroy', $role) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este rol? Esta acción no se puede deshacer.')">
                                                <i class="bi bi-trash text-sm"></i>
                                            </button>
                                        </form>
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
                    <i class="bi bi-shield-slash"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">No hay roles creados</h3>
                <p class="text-sm text-gray-500 mb-4">Comienza creando tu primer rol para gestionar los permisos del sistema.</p>
                <a href="{{ route('roles.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-plus-lg"></i>
                    Crear Rol
                </a>
            </div>
        @endif
    </div>
</div>

<script>
    document.getElementById('searchRoles').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('.role-row');
        
        rows.forEach(row => {
            const roleName = row.getAttribute('data-role-name');
            if (roleName.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
