@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-people text-indigo-600"></i>
                Creación de Propietarios
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Registra un nuevo propietario con usuario y propiedad</p>
        </div>
        <a href="{{ route('propietarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Flash Messages --}}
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

            <div class="p-4 border-b border-gray-200">
                <label for="tipo" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-house mr-1"></i>Tipo de Propiedad <span class="text-red-500">*</span>
                </label>
                <select class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('tipo') border-red-500 @enderror" id="tipo" name="tipo" required onchange="togglePropertyFields()">
                    <option value="">Seleccionar tipo...</option>
                    <option value="casa" {{ old('tipo') === 'casa' ? 'selected' : '' }}>Casa</option>
                    <option value="torre" {{ old('tipo') === 'torre' ? 'selected' : '' }}>Torre/Apartamento</option>
                </select>
                @error('tipo')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Selecciona el tipo de propiedad (obligatorio)</div>
            </div>

            <div class="p-4 border-b border-gray-200" id="casa-fields" style="display: none;">
                <label for="casa_numero" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-house-door mr-1"></i>Número de Casa
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('casa_numero') border-red-500 @enderror" id="casa_numero" name="casa_numero" value="{{ old('casa_numero') }}" placeholder="Ej: 19">
                @error('casa_numero')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa el número de la casa</div>
            </div>

            <div class="p-4 border-b border-gray-200" id="torre-fields" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="torre" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="bi bi-building mr-1"></i>Torre
                        </label>
                        <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('torre') border-red-500 @enderror" id="torre" name="torre" value="{{ old('torre') }}" placeholder="Ej: Torre A">
                        @error('torre')
                            <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="apartamento" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="bi bi-door-open mr-1"></i>Apartamento
                        </label>
                        <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('apartamento') border-red-500 @enderror" id="apartamento" name="apartamento" value="{{ old('apartamento') }}" placeholder="Ej: 301">
                        @error('apartamento')
                            <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="p-4 flex gap-2 justify-end">
                <a href="{{ route('propietarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="bi bi-x-circle"></i>
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-check-circle"></i>
                    Guardar Propietario
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePropertyFields() {
        const tipo = document.getElementById('tipo').value;
        const casaFields = document.getElementById('casa-fields');
        const torreFields = document.getElementById('torre-fields');

        if (tipo === 'casa') {
            casaFields.style.display = 'block';
            torreFields.style.display = 'none';
            document.getElementById('casa_numero').required = true;
            document.getElementById('torre').required = false;
            document.getElementById('apartamento').required = false;
        } else if (tipo === 'torre') {
            casaFields.style.display = 'none';
            torreFields.style.display = 'block';
            document.getElementById('casa_numero').required = false;
            document.getElementById('torre').required = true;
            document.getElementById('apartamento').required = true;
        } else {
            casaFields.style.display = 'none';
            torreFields.style.display = 'none';
            document.getElementById('casa_numero').required = false;
            document.getElementById('torre').required = false;
            document.getElementById('apartamento').required = false;
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        togglePropertyFields();

        // Add form validation before submit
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

            console.log('Form validation passed, submitting...');
            return true;
        });
    });
</script>
@endsection
