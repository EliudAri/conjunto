<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);">
    <div class="relative w-full sm:max-w-md mt-6 px-8 py-8 bg-white bg-opacity-15 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white border-opacity-30">
        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-white/5"></div>
        
        <div class="relative z-10">
            <div class="text-center mb-8">
                {{ $logo }}
                @isset($title)
                    <h2 class="text-3xl font-bold text-white mt-4">{{ $title }}</h2>
                @endisset
                @isset($subtitle)
                    <p class="text-white text-opacity-90 mt-2 text-sm">{{ $subtitle }}</p>
                @endisset
            </div>
            {{ $slot }}
        </div>
    </div>
</div>
