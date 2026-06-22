@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="p-6 border-b border-gray-200">
                <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <i class="bi bi-key text-indigo-600"></i>
                    Cambiar Contraseña
                </h1>
                <p class="text-sm text-gray-500 mt-1">Debes cambiar tu contraseña para continuar</p>
            </div>

            <form method="POST" action="{{ route('password.change.update') }}" class="p-6">
                @csrf

                @if(session('error'))
                    <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-3 flex items-center gap-2">
                        <i class="bi bi-exclamation-circle text-red-600"></i>
                        <span class="text-sm text-red-700">{{ session('error') }}</span>
                    </div>
                @endif

                <div class="mb-4">
                    <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="bi bi-lock mr-1"></i>Contraseña Actual
                    </label>
                    <input type="password" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('current_password') border-red-500 @enderror" id="current_password" name="current_password" required>
                    @error('current_password')
                        <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="bi bi-key mr-1"></i>Nueva Contraseña
                    </label>
                    <input type="password" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('password') border-red-500 @enderror" id="password" name="password" placeholder="Mínimo 8 caracteres" required>
                    @error('password')
                        <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="bi bi-key mr-1"></i>Confirmar Nueva Contraseña
                    </label>
                    <input type="password" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('password_confirmation') border-red-500 @enderror" id="password_confirmation" name="password_confirmation" placeholder="Repite la nueva contraseña" required>
                    @error('password_confirmation')
                        <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-check-circle"></i>
                    Cambiar Contraseña
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
