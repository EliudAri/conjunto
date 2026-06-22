@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-shield-lock text-indigo-600"></i>
                Edición de Roles
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Modifica los permisos y nombre del rol</p>
        </div>
        <a href="{{ route('roles.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('roles.update', $role) }}">
            @csrf
            @method('PUT')

            <div class="p-4 border-b border-gray-200">
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-tag mr-1"></i>Nombre del Rol
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('name') border-red-500 @enderror" id="name" name="name" value="{{ old('name', $role->name) }}" placeholder="Ej: editor, moderador, etc." required>
                @error('name')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa un nombre descriptivo para el rol (ej: administrador, editor, moderador)</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-semibold text-gray-700">
                        <i class="bi bi-check-square mr-1"></i>Permisos Asignados
                    </label>
                    <div class="flex items-center gap-2">
                        <input class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer" type="checkbox" id="selectAllPermissions">
                        <label for="selectAllPermissions" class="text-xs text-gray-700 cursor-pointer font-medium">Seleccionar todos</label>
                    </div>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-3" style="max-height: 400px; overflow-y: auto;">
                    @if($groupedPermissions->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($groupedPermissions as $category => $categoryPermissions)
                                <div class="bg-white border border-gray-200 rounded-lg p-3">
                                    <h3 class="text-sm font-semibold text-gray-900 mb-2 flex items-center gap-2">
                                        <i class="bi bi-folder text-indigo-600"></i>
                                        {{ ucfirst($category) }}
                                    </h3>
                                    <div class="space-y-1">
                                        @foreach($categoryPermissions as $permission)
                                            <div class="flex items-center gap-2 p-1.5 rounded hover:bg-gray-50 transition-colors">
                                                <input class="permission-checkbox w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="permission_{{ $permission->name }}" @if($role->hasPermissionTo($permission->name)) checked @endif @if(old('permissions') && in_array($permission->name, old('permissions'))) checked @endif>
                                                <label class="text-xs text-gray-700 break-all cursor-pointer" for="permission_{{ $permission->name }}">
                                                    <code class="bg-gray-100 px-1 py-0.5 rounded">{{ $permission->name }}</code>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-gray-500 py-3 text-sm">
                            <i class="bi bi-info-circle mr-1"></i>No hay permisos disponibles. Ejecuta <code class="bg-gray-100 px-1 py-0.5 rounded">php artisan permissions:sync-views</code> para generar permisos.
                        </div>
                    @endif
                </div>
                <div class="mt-2 text-xs text-gray-500">Selecciona los permisos que tendrá este rol</div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const selectAllCheckbox = document.getElementById('selectAllPermissions');
                    const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');

                    selectAllCheckbox.addEventListener('change', function() {
                        permissionCheckboxes.forEach(checkbox => {
                            checkbox.checked = this.checked;
                        });
                    });

                    permissionCheckboxes.forEach(checkbox => {
                        checkbox.addEventListener('change', function() {
                            selectAllCheckbox.checked = Array.from(permissionCheckboxes).every(cb => cb.checked);
                        });
                    });
                });
            </script>

            <div class="p-4 flex gap-2 justify-end">
                <a href="{{ route('roles.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="bi bi-x-circle"></i>
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-check-circle"></i>
                    Actualizar Rol
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
