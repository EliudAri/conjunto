@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-people text-indigo-600"></i>
                Detalles del Propietario
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Información detallada del propietario</p>
        </div>
        <a href="{{ route('propietarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Details Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-4">
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-lg bg-indigo-100 flex items-center justify-center text-2xl text-indigo-600">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $propietario->nombre_completo }}</h2>
                    <p class="text-sm text-gray-500">{{ $propietario->correo }}</p>
                </div>
            </div>
        </div>
        
        <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Nombres</div>
                <div class="text-sm font-semibold text-gray-900">{{ $propietario->nombres }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Apellidos</div>
                <div class="text-sm font-semibold text-gray-900">{{ $propietario->apellidos }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Teléfono</div>
                <div class="text-sm font-semibold text-gray-900">{{ $propietario->telefono }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Correo</div>
                <div class="text-sm font-semibold text-gray-900">{{ $propietario->correo }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3 md:col-span-2">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Propiedad Asignada</div>
                <div class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                    <span class="px-2 py-0.5 text-[11px] font-medium {{ $propietario->property->tipo === 'torre' ? 'bg-cyan-100 text-cyan-700' : 'bg-emerald-100 text-emerald-700' }} rounded">{{ $propietario->property->direccion }}</span>
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Fecha de Registro</div>
                <div class="text-sm font-semibold text-gray-900">{{ $propietario->created_at->format('d/m/Y') }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Última Actualización</div>
                <div class="text-sm font-semibold text-gray-900">{{ $propietario->updated_at->format('d/m/Y') }}</div>
            </div>
        </div>

        <div class="p-4 border-t border-gray-200 flex gap-2 justify-end">
            <a href="{{ route('propietarios.edit', $propietario) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition-colors">
                <i class="bi bi-pencil"></i>
                Editar
            </a>
        </div>
    </div>

    {{-- Property Details Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
                <i class="bi bi-building text-indigo-600"></i>
                Información de la Propiedad
            </h3>
        </div>
        
        <div class="p-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg {{ $propietario->property->tipo === 'torre' ? 'bg-cyan-100 text-cyan-600' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center text-xl">
                    <i class="bi bi-{{ $propietario->property->tipo === 'torre' ? 'building' : 'house' }}"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">{{ $propietario->property->direccion }}</div>
                    <div class="text-sm text-gray-500">{{ ucfirst($propietario->property->tipo) }}</div>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('propiedades.show', $propietario->property) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg hover:bg-indigo-200 transition-colors">
                    <i class="bi bi-eye"></i>
                    Ver detalles de la propiedad
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
