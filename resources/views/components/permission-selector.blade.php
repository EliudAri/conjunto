@props(['groupedPermissions', 'role' => null])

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
                                    <input class="permission-checkbox w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="permission_{{ $permission->name }}" @if($role && $role->hasPermissionTo($permission->name)) checked @endif @if(old('permissions') && in_array($permission->name, old('permissions'))) checked @endif>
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
