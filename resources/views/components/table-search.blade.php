@props(['placeholder', 'id', 'count', 'countLabel'])

<div class="p-3 border-b border-gray-200 flex flex-col sm:flex-row gap-3 justify-between items-start sm:items-center">
    <div class="relative flex-1 max-w-md">
        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="text" placeholder="{{ $placeholder }}" id="{{ $id }}" class="w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
    </div>
    <span class="text-xs text-gray-500">{{ $count }} {{ $countLabel }}</span>
</div>
