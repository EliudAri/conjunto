@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-shield-lock text-indigo-600"></i>
                Detalles del Rol
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Visualiza la información y permisos del rol</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('roles.edit', $role) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition-colors">
                <i class="bi bi-pencil"></i>
                Editar
            </a>
            <a href="{{ route('roles.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                <i class="bi bi-arrow-left"></i>
                Volver
            </a>
        </div>
    </div>

    {{-- Info Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-4">
        <div class="p-4 border-b border-gray-200">
            <h2 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <i class="bi bi-info-circle text-indigo-600"></i>
                Información del Rol
            </h2>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <i class="bi bi-hash"></i>
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">ID</div>
                        <div class="text-sm font-medium text-gray-900">{{ $role->id }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center text-cyan-600">
                        <i class="bi bi-tag"></i>
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Nombre</div>
                        <div class="text-sm font-medium text-gray-900">{{ $role->name }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Guard</div>
                        <div class="text-sm font-medium text-gray-900">{{ $role->guard_name }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600">
                        <i class="bi bi-calendar"></i>
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Fecha de Creación</div>
                        <div class="text-sm font-medium text-gray-900">{{ $role->created_at ? $role->created_at->format('d/m/Y H:i') : '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Permissions Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <h2 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <i class="bi bi-key text-indigo-600"></i>
                Permisos Asignados ({{ $role->permissions->count() }})
            </h2>
        </div>
        <div class="p-4">
            @if($role->permissions->count() > 0)
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-3" style="max-height: 400px; overflow-y: auto;">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        @foreach($role->permissions as $permission)
                            <div class="flex items-center gap-2 p-2 rounded hover:bg-gray-100 transition-colors">
                                <i class="bi bi-check-circle text-emerald-500 text-sm"></i>
                                <code class="text-xs text-gray-700 bg-gray-100 px-2 py-0.5 rounded break-all">{{ $permission->name }}</code>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="text-center py-8 px-4">
                    <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 mx-auto mb-3">
                        <i class="bi bi-shield-slash text-xl"></i>
                    </div>
                    <p class="text-sm text-gray-500">Este rol no tiene permisos asignados.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
