@props(['icon', 'title', 'description', 'actionRoute' => null, 'actionLabel' => null])

<div class="text-center py-12 px-4">
    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 text-2xl mx-auto mb-3">
        <i class="bi {{ $icon }}"></i>
    </div>
    <h3 class="text-base font-semibold text-gray-900 mb-1">{{ $title }}</h3>
    <p class="text-sm text-gray-500 mb-4">{{ $description }}</p>
    @if($actionRoute)
        <a href="{{ $actionRoute }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
            <i class="bi bi-plus-lg"></i>
            {{ $actionLabel }}
        </a>
    @endif
</div>
