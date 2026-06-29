@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Info Alert --}}
    @if(session('info'))
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                <i class="bi bi-info-circle"></i>
            </div>
            <div class="text-sm text-blue-800">{{ session('info') }}</div>
        </div>
    @endif
    
    {{-- Error Alert --}}
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="text-sm text-red-800">{{ session('error') }}</div>
        </div>
    @endif
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-house-door text-indigo-600"></i>
                Asignar Propiedad a Usuario
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Asigna una propiedad existente o crea una nueva para {{ $user->name }}</p>
        </div>
        <a href="{{ route('usuarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('usuarios.assign-property.store', $user) }}">
            @csrf
            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">
            
            <div class="p-4 border-b border-gray-200">
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    <i class="bi bi-question-circle mr-1"></i>¿Qué deseas hacer?
                </label>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="action" value="existing" class="w-4 h-4 text-indigo-600" {{ old('action') === 'new' ? '' : 'checked' }} onchange="toggleAction()">
                        <div>
                            <span class="font-medium text-gray-900">Asignar propiedad existente</span>
                            <p class="text-xs text-gray-500">Selecciona una propiedad que no tenga propietario</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="action" value="new" class="w-4 h-4 text-indigo-600" {{ old('action') === 'new' ? 'checked' : '' }} onchange="toggleAction()">
                        <div>
                            <span class="font-medium text-gray-900">Crear nueva propiedad</span>
                            <p class="text-xs text-gray-500">Crea una nueva casa o apartamento para el usuario</p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Propiedad Existente --}}
            <div id="existingProperty" class="p-4 border-b border-gray-200">
                <label for="property_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-building mr-1"></i>Seleccionar Propiedad
                </label>
                <select class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('property_id') border-red-500 @enderror" id="property_id" name="property_id">
                    <option value="">Seleccionar propiedad...</option>
                    @foreach($propiedades as $propiedad)
                        <option value="{{ $propiedad->id }}" {{ old('property_id') == $propiedad->id ? 'selected' : '' }}>
                            @if($propiedad->tipo == 'torre')
                                Torre {{ $propiedad->torre }} - Apartamento {{ $propiedad->apartamento }}
                            @else
                                Casa {{ $propiedad->casa_numero }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('property_id')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                @if($propiedades->isEmpty())
                    <div class="mt-2 text-xs text-gray-500">No hay propiedades disponibles sin propietario. Crea una nueva propiedad.</div>
                @endif
            </div>

            {{-- Nueva Propiedad --}}
            <div id="newProperty" class="p-4 border-b border-gray-200 hidden">
                <div class="mb-4">
                    <label for="tipo" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="bi bi-tag mr-1"></i>Tipo de Propiedad
                    </label>
                    <select class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('tipo') border-red-500 @enderror" id="tipo" name="tipo" required onchange="togglePropertyFields()">
                        <option value="">Seleccionar tipo...</option>
                        <option value="torre" {{ old('tipo') === 'torre' ? 'selected' : '' }}>Torre/Apartamento</option>
                        <option value="casa" {{ old('tipo') === 'casa' ? 'selected' : '' }}>Casa</option>
                    </select>
                    @error('tipo')
                        <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Campos para Torre --}}
                <div id="torreFields" class="mb-4 hidden">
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
                                <i class="bi bi-door-closed mr-1"></i>Apartamento
                            </label>
                            <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('apartamento') border-red-500 @enderror" id="apartamento" name="apartamento" value="{{ old('apartamento') }}" placeholder="Ej: 101">
                            @error('apartamento')
                                <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Campos para Casa --}}
                <div id="casaFields" class="mb-4 hidden">
                    <div>
                        <label for="casa_numero" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="bi bi-house mr-1"></i>Número de Casa
                        </label>
                        <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('casa_numero') border-red-500 @enderror" id="casa_numero" name="casa_numero" value="{{ old('casa_numero') }}" placeholder="Ej: 15">
                        @error('casa_numero')
                            <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="p-4 flex gap-2 justify-end">
                <a href="{{ route('usuarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="bi bi-x-circle"></i>
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-check-circle"></i>
                    Asignar Propiedad
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleAction() {
        const action = document.querySelector('input[name="action"]:checked').value;
        const existingProperty = document.getElementById('existingProperty');
        const newProperty = document.getElementById('newProperty');
        
        if (action === 'existing') {
            existingProperty.classList.remove('hidden');
            newProperty.classList.add('hidden');
        } else {
            existingProperty.classList.add('hidden');
            newProperty.classList.remove('hidden');
        }
    }

    function togglePropertyFields() {
        const tipo = document.getElementById('tipo').value;
        const torreFields = document.getElementById('torreFields');
        const casaFields = document.getElementById('casaFields');
        
        if (tipo === 'torre') {
            torreFields.classList.remove('hidden');
            casaFields.classList.add('hidden');
            document.getElementById('torre').required = true;
            document.getElementById('apartamento').required = true;
            document.getElementById('casa_numero').required = false;
        } else if (tipo === 'casa') {
            torreFields.classList.add('hidden');
            casaFields.classList.remove('hidden');
            document.getElementById('torre').required = false;
            document.getElementById('apartamento').required = false;
            document.getElementById('casa_numero').required = true;
        } else {
            torreFields.classList.add('hidden');
            casaFields.classList.add('hidden');
            document.getElementById('torre').required = false;
            document.getElementById('apartamento').required = false;
            document.getElementById('casa_numero').required = false;
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleAction();
        togglePropertyFields();
    });
</script>
@endsection
