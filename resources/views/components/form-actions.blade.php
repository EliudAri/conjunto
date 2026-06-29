@props(['cancelRoute', 'submitLabel'])

<div class="p-4 flex gap-2 justify-end">
    <a href="{{ $cancelRoute }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
        <i class="bi bi-x-circle"></i>
        Cancelar
    </a>
    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
        <i class="bi bi-check-circle"></i>
        {{ $submitLabel }}
    </button>
</div>
