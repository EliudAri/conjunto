<x-guest-layout>
    <x-authentication-card title="REGISTRO" subtitle="">
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <x-label for="name" value="{{ __('Name') }}" class="block text-sm font-medium text-white mb-2" />
                <x-input id="name" class="block w-full px-4 py-3 bg-white bg-opacity-90 border border-white border-opacity-40 rounded-lg focus:ring-2 focus:ring-white focus:border-white transition-colors text-gray-800" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            </div>

            <div>
                <x-label for="email" value="{{ __('Email') }}" class="block text-sm font-medium text-white mb-2" />
                <x-input id="email" class="block w-full px-4 py-3 bg-white bg-opacity-90 border border-white border-opacity-40 rounded-lg focus:ring-2 focus:ring-white focus:border-white transition-colors text-gray-800" type="email" name="email" :value="old('email')" required autocomplete="username" />
            </div>

            <div>
                <x-label for="password" value="{{ __('Password') }}" class="block text-sm font-medium text-white mb-2" />
                <x-input id="password" class="block w-full px-4 py-3 bg-white bg-opacity-90 border border-white border-opacity-40 rounded-lg focus:ring-2 focus:ring-white focus:border-white transition-colors text-gray-800" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div>
                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" class="block text-sm font-medium text-white mb-2" />
                <x-input id="password_confirmation" class="block w-full px-4 py-3 bg-white bg-opacity-90 border border-white border-opacity-40 rounded-lg focus:ring-2 focus:ring-white focus:border-white transition-colors text-gray-800" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div>
                    <label for="terms" class="flex items-start">
                        <x-checkbox name="terms" id="terms" required class="rounded border-white border-opacity-60 text-white focus:ring-white mt-1" />
                        <div class="ms-2 text-sm text-white text-opacity-90">
                            {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                    'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="text-white hover:text-white font-medium">'.__('Terms of Service').'</a>',
                                    'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="text-white hover:text-white font-medium">'.__('Privacy Policy').'</a>',
                            ]) !!}
                        </div>
                    </label>
                </div>
            @endif

            <div class="flex items-center justify-between">
                <a class="text-sm text-white text-opacity-90 hover:text-white font-medium" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>
            </div>

            <div>
                <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold rounded-xl shadow-xl hover:shadow-2xl transform hover:-translate-y-0.5 transition-all duration-300 border border-white border-opacity-20">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
