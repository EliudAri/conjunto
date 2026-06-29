@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-people text-indigo-600"></i>
                Edición de Propietario
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Edita la información del propietario</p>
        </div>
        <a href="{{ route('propietarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('propietarios.update', $propietario) }}">
            @csrf
            @method('PUT')

            <div class="p-4 border-b border-gray-200">
                <label for="nombres" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-person mr-1"></i>Nombres
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('nombres') border-red-500 @enderror" id="nombres" name="nombres" value="{{ old('nombres', $propietario->nombres) }}" placeholder="Ej: Juan Carlos" required>
                @error('nombres')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa los nombres del propietario</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="apellidos" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-person mr-1"></i>Apellidos
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('apellidos') border-red-500 @enderror" id="apellidos" name="apellidos" value="{{ old('apellidos', $propietario->apellidos) }}" placeholder="Ej: Pérez Rodríguez" required>
                @error('apellidos')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa los apellidos del propietario</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="telefono" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-telephone mr-1"></i>Teléfono
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('telefono') border-red-500 @enderror" id="telefono" name="telefono" value="{{ old('telefono', $propietario->telefono) }}" placeholder="Ej: +57 300 123 4567" required>
                @error('telefono')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa el número de teléfono del propietario</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-envelope mr-1"></i>Correo Electrónico
                </label>
                <input type="email" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('correo') border-red-500 @enderror" id="correo" name="correo" value="{{ old('correo', $propietario->correo) }}" placeholder="Ej: juan.perez@email.com" required>
                @error('correo')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Ingresa el correo electrónico del propietario</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="property_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-building mr-1"></i>Propiedad Asignada
                </label>
                <select class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('property_id') border-red-500 @enderror" id="property_id" name="property_id" required>
                    <option value="">Seleccionar propiedad...</option>
                    @foreach($propiedades as $property)
                        <option value="{{ $property->id }}" {{ old('property_id', $propietario->property_id) == $property->id ? 'selected' : '' }}>
                            {{ $property->direccion }}
                        </option>
                    @endforeach
                </select>
                @error('property_id')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Selecciona la propiedad asignada al propietario</div>
            </div>

            <div class="p-4 flex gap-2 justify-end">
                <a href="{{ route('propietarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="bi bi-x-circle"></i>
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-check-circle"></i>
                    Actualizar Propietario
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
