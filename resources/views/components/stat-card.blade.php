@props(['icon', 'label', 'value', 'color' => 'indigo'])

<div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
    <div class="w-10 h-10 rounded-full bg-{{ $color }}-100 flex items-center justify-center text-{{ $color }}-600">
        <i class="bi {{ $icon }}"></i>
    </div>
    <div>
        <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">{{ $label }}</div>
        <div class="text-lg font-bold text-gray-900">{{ $value }}</div>
    </div>
</div>
