@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Error Alert --}}
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="text-sm text-red-800">{{ session('error') }}</div>
        </div>
    @endif
    
    {{-- Success Alert --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="text-sm text-green-800">{{ session('success') }}</div>
        </div>
    @endif
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-building text-indigo-600"></i>
                Edición de Propiedad
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Edita la información de la propiedad</p>
        </div>
        <a href="{{ route('propiedades.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('propiedades.update', $property) }}">
            @csrf
            @method('PUT')

            <div class="p-4 border-b border-gray-200">
                <label for="tipo" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-tag mr-1"></i>Tipo de Propiedad
                </label>
                <select class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('tipo') border-red-500 @enderror" id="tipo" name="tipo" required onchange="togglePropertyFields()">
                    <option value="">Seleccionar tipo...</option>
                    <option value="torre" {{ old('tipo', $property->tipo) === 'torre' ? 'selected' : '' }}>Torre/Apartamento</option>
                    <option value="casa" {{ old('tipo', $property->tipo) === 'casa' ? 'selected' : '' }}>Casa</option>
                </select>
                @error('tipo')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Selecciona el tipo de propiedad</div>
            </div>

            {{-- Campos para Torre --}}
            <div id="torreFields" class="p-4 border-b border-gray-200 hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="torre" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="bi bi-building mr-1"></i>Torre
                        </label>
                        <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('torre') border-red-500 @enderror" id="torre" name="torre" value="{{ old('torre', $property->torre) }}" placeholder="Ej: Torre A">
                        @error('torre')
                            <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="apartamento" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="bi bi-door-closed mr-1"></i>Apartamento
                        </label>
                        <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('apartamento') border-red-500 @enderror" id="apartamento" name="apartamento" value="{{ old('apartamento', $property->apartamento) }}" placeholder="Ej: 101">
                        @error('apartamento')
                            <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Campos para Casa --}}
            <div id="casaFields" class="p-4 border-b border-gray-200 hidden">
                <div>
                    <label for="casa_numero" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="bi bi-house mr-1"></i>Número de Casa
                    </label>
                    <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('casa_numero') border-red-500 @enderror" id="casa_numero" name="casa_numero" value="{{ old('casa_numero', $property->casa_numero) }}" placeholder="Ej: 15">
                    @error('casa_numero')
                        <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="p-4 flex gap-2 justify-end">
                <a href="{{ route('propiedades.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="bi bi-x-circle"></i>
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-check-circle"></i>
                    Actualizar Propiedad
                </button>
            </div>
        </form>
    </div>
</div>

<script>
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
        togglePropertyFields();
    });
</script>
@endsection
