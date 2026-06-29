@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-person-plus text-indigo-600"></i>
                Nuevo Usuario
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Crear un nuevo usuario en el sistema</p>
        </div>
        <a href="{{ route('usuarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('usuarios.store') }}">
            @csrf
            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">

            <div class="p-4 border-b border-gray-200">
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-person mr-1"></i>Nombre
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('name') border-red-500 @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Nombre completo del usuario" required>
                @error('name')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Nombre completo del usuario (obligatorio)</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-envelope mr-1"></i>Correo Electrónico
                </label>
                <input type="email" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('email') border-red-500 @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="usuario@ejemplo.com" required>
                @error('email')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Correo electrónico del usuario (obligatorio). La contraseña será generada automáticamente y enviada por correo.</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-shield mr-1"></i>Roles
                </label>
                <div class="space-y-2">
                    @foreach($roles as $role)
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="role_{{ $role->name }}" name="roles[]" value="{{ $role->name }}" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <label for="role_{{ $role->name }}" class="text-sm text-gray-700 cursor-pointer">{{ ucfirst($role->name) }}</label>
                        </div>
                    @endforeach
                </div>
                <div class="mt-1 text-xs text-gray-500">Seleccione los roles que tendrá el usuario (opcional)</div>
            </div>

            <div class="p-4 flex gap-2 justify-end">
                <a href="{{ route('usuarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="bi bi-x-circle"></i>
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-check-circle"></i>
                    Crear Usuario
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
