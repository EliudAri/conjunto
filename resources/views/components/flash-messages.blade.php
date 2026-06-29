@if(session('success'))
    <div class="mb-4 bg-emerald-50 border border-emerald-200 rounded-lg p-3 flex items-center gap-2">
        <i class="bi bi-check-circle text-emerald-600"></i>
        <span class="text-sm text-emerald-700">{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-3 flex items-center gap-2">
        <i class="bi bi-exclamation-circle text-red-600"></i>
        <span class="text-sm text-red-700">{{ session('error') }}</span>
    </div>
@endif

@if(session('info'))
    <div class="mb-4 bg-blue-50 border border-blue-200 rounded-lg p-3 flex items-center gap-2">
        <i class="bi bi-info-circle text-blue-600"></i>
        <span class="text-sm text-blue-700">{{ session('info') }}</span>
    </div>
@endif
