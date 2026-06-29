@props(['showRoute', 'editRoute', 'deleteRoute', 'deleteConfirmMessage' => '¿Estás seguro de eliminar este elemento? Esta acción no se puede deshacer.'])

<div class="flex items-center justify-end gap-1">
    <a href="{{ $showRoute }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-colors" title="Ver detalles">
        <i class="bi bi-eye text-sm"></i>
    </a>
    <a href="{{ $editRoute }}" class="p-1.5 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded transition-colors" title="Editar">
        <i class="bi bi-pencil text-sm"></i>
    </a>
    <form action="{{ $deleteRoute }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">
        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Eliminar" onclick="return confirm('{{ $deleteConfirmMessage }}')">
            <i class="bi bi-trash text-sm"></i>
        </button>
    </form>
</div>
