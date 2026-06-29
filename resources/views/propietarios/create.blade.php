@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">

    <x-page-header
        title="Creación de Propietarios"
        subtitle="Registra un nuevo propietario con usuario y propiedad"
        icon="bi-people"
        :backRoute="route('propietarios.index')"
    />

    <x-flash-messages />

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('propietarios.store') }}">
            @csrf
            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">

            {{-- User Information Section --}}
            <div class="p-4 border-b border-gray-200 bg-indigo-50">
                <h2 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                    <i class="bi bi-person-lock text-indigo-600"></i>
                    Información de Usuario (Login)
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">El sistema generará automáticamente una contraseña y la enviará por correo</p>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-envelope mr-1"></i>Correo Electrónico (Usuario)
                </label>
                <input type="email" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('email') border-red-500 @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Ej: juan.perez@email.com" required>
                @error('email')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Este correo será usado para iniciar sesión y recibir la contraseña</div>
            </div>

            {{-- Propietario Information Section --}}
            <div class="p-4 border-b border-gray-200 bg-indigo-50">
                <h2 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                    <i class="bi bi-person text-indigo-600"></i>
                    Información del Propietario
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Datos personales del propietario</p>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="nombres" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-person mr-1"></i>Nombres
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('nombres') border-red-500 @enderror" id="nombres" name="nombres" value="{{ old('nombres') }}" placeholder="Ej: Juan Carlos" required>
                @error('nombres')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa los nombres del propietario</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="apellidos" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-person mr-1"></i>Apellidos
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('apellidos') border-red-500 @enderror" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" placeholder="Ej: Pérez Rodríguez" required>
                @error('apellidos')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa los apellidos del propietario</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="telefono" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-telephone mr-1"></i>Teléfono
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('telefono') border-red-500 @enderror" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej: +57 300 123 4567" required>
                @error('telefono')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa el número de teléfono del propietario</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-envelope mr-1"></i>Correo Electrónico (Contacto)
                </label>
                <input type="email" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('correo') border-red-500 @enderror" id="correo" name="correo" value="{{ old('correo') }}" placeholder="Ej: juan.perez@email.com" required>
                @error('correo')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Correo de contacto del propietario (puede ser el mismo que el de usuario)</div>
            </div>

            {{-- Property Information Section --}}
            <div class="p-4 border-b border-gray-200 bg-indigo-50">
                <h2 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                    <i class="bi bi-building text-indigo-600"></i>
                    Información de la Propiedad
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Datos de la casa, edificio o apartamento</p>
            </div>

            <x-property-type-fields />

            <x-form-actions :cancelRoute="route('propietarios.index')" submitLabel="Guardar Propietario" />
        </form>
    </div>
</div>

<script src="{{ asset('js/property-fields.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const tipo = document.getElementById('tipo').value;
            if (!tipo) {
                e.preventDefault();
                alert('Por favor selecciona el tipo de propiedad (Casa o Torre/Apartamento)');
                document.getElementById('tipo').focus();
                return false;
            }

            if (tipo === 'casa' && !document.getElementById('casa_numero').value) {
                e.preventDefault();
                alert('Por favor ingresa el número de casa');
                document.getElementById('casa_numero').focus();
                return false;
            }

            if (tipo === 'torre') {
                if (!document.getElementById('torre').value) {
                    e.preventDefault();
                    alert('Por favor ingresa la torre');
                    document.getElementById('torre').focus();
                    return false;
                }
                if (!document.getElementById('apartamento').value) {
                    e.preventDefault();
                    alert('Por favor ingresa el apartamento');
                    document.getElementById('apartamento').focus();
                    return false;
                }
            }

            return true;
        });
    });
</script>
@endsection
