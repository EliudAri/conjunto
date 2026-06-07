<x-guest-layout>
    <x-authentication-card title="LOGIN" subtitle="">
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 p-3 bg-white bg-opacity-30 backdrop-blur-sm border border-white border-opacity-40 rounded-lg text-sm text-white">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email') }}" class="block text-sm font-medium text-white mb-2" />
                <x-input id="email" class="block w-full px-4 py-3 bg-white bg-opacity-90 border border-white border-opacity-40 rounded-lg focus:ring-2 focus:ring-white focus:border-white transition-colors text-gray-800" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div>
                <x-label for="password" value="{{ __('Password') }}" class="block text-sm font-medium text-white mb-2" />
                <x-input id="password" class="block w-full px-4 py-3 bg-white bg-opacity-90 border border-white border-opacity-40 rounded-lg focus:ring-2 focus:ring-white focus:border-white transition-colors text-gray-800" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" class="rounded border-white border-opacity-60 text-white focus:ring-white" />
                    <span class="ms-2 text-sm text-white text-opacity-90">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-white text-opacity-90 hover:text-white font-medium" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <div>
                <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold rounded-xl shadow-xl hover:shadow-2xl transform hover:-translate-y-0.5 transition-all duration-300 border border-white border-opacity-20">
                    {{ __('Log in') }}
                </button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
