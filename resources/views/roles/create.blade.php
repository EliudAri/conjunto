@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    <x-page-header
        title="Creación de Roles"
        subtitle="Crea un nuevo rol y asigna los permisos correspondientes"
        icon="bi-shield-lock"
        :backRoute="route('roles.index')"
    />

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('roles.store') }}">
            @csrf
            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">

            <div class="p-4 border-b border-gray-200">
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-tag mr-1"></i>Nombre del Rol
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('name') border-red-500 @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Ej: editor, moderador, etc." required>
                @error('name')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa un nombre descriptivo para el rol (ej: administrador, editor, moderador)</div>
            </div>

            <x-permission-selector :groupedPermissions="$groupedPermissions" />

            <x-form-actions :cancelRoute="route('roles.index')" submitLabel="Guardar Rol" />
        </form>
    </div>
</div>
@endsection
