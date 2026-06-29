@props(['title', 'subtitle', 'icon', 'actionRoute' => null, 'actionLabel' => null, 'actionIcon' => 'bi-plus-lg', 'backRoute' => null])

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
    <div>
        <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
            <i class="bi {{ $icon }} text-indigo-600"></i>
            {{ $title }}
        </h1>
        <p class="text-sm text-gray-500 mt-0.5">{{ $subtitle }}</p>
    </div>
    @if($actionRoute)
        <a href="{{ $actionRoute }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
            <i class="bi {{ $actionIcon }}"></i>
            {{ $actionLabel }}
        </a>
    @elseif($backRoute)
        <a href="{{ $backRoute }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    @else
        {{ $slot }}
    @endif
</div>
