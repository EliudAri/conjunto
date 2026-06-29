@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-people text-indigo-600"></i>
                Gestión de Usuarios
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Administra los usuarios del sistema</p>
        </div>
        @can('usuarios.create')
        <a href="{{ route('usuarios.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
            <i class="bi bi-plus-lg"></i>
            Nuevo Usuario
        </a>
        @endcan
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-4">
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Total</div>
                <div class="text-lg font-bold text-gray-900">{{ $users->count() }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                <i class="bi bi-shield-check"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Administradores</div>
                <div class="text-lg font-bold text-gray-900">{{ $adminCount }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center text-cyan-600">
                <i class="bi bi-person-badge"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Propietarios</div>
                <div class="text-lg font-bold text-gray-900">{{ $propietarioCount }}</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        @if($users->count() > 0)
            {{-- Search --}}
            <div class="p-3 border-b border-gray-200 flex flex-col sm:flex-row gap-3 justify-between items-start sm:items-center">
                <div class="relative flex-1 max-w-md">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" placeholder="Buscar usuarios..." id="searchUsers" class="w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
                <span class="text-xs text-gray-500">{{ $users->count() }} usuario(s) encontrado(s)</span>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full" id="usersTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-person mr-1"></i>Nombre
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-envelope mr-1"></i>Email
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-shield mr-1"></i>Rol
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-calendar mr-1"></i>Registrado
                            </th>
                            <th class="text-right px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr class="user-row hover:bg-gray-50 transition-colors" data-user-name="{{ strtolower($user->name) }}" data-user-email="{{ strtolower($user->email) }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 text-sm">{{ $user->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $user->email }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    @foreach($user->roles as $role)
                                        <span class="px-2 py-0.5 text-[11px] font-medium {{ $role->name === 'admin' ? 'bg-emerald-100 text-emerald-700' : 'bg-cyan-100 text-cyan-700' }} rounded">{{ ucfirst($role->name) }}</span>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $user->created_at->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('usuarios.show', $user) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-colors" title="Ver detalles">
                                            <i class="bi bi-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('usuarios.edit', $user) }}" class="p-1.5 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded transition-colors" title="Editar">
                                            <i class="bi bi-pencil text-sm"></i>
                                        </a>
                                        @can('usuarios.destroy')
                                        <form action="{{ route('usuarios.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar este usuario?');">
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
                    <i class="bi bi-people-slash"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">No hay usuarios registrados</h3>
                <p class="text-sm text-gray-500 mb-4">No se encontraron usuarios en el sistema.</p>
            </div>
        @endif
    </div>
</div>

<script>
    document.getElementById('searchUsers').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('.user-row');
        
        rows.forEach(row => {
            const userName = row.getAttribute('data-user-name');
            const userEmail = row.getAttribute('data-user-email');
            if (userName.includes(searchValue) || userEmail.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
