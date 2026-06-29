@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-building text-indigo-600"></i>
                Detalles de Propiedad
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Información detallada de la propiedad</p>
        </div>
        <a href="{{ route('propiedades.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Details Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-4">
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-lg {{ $property->tipo === 'torre' ? 'bg-cyan-100 text-cyan-600' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center text-2xl">
                    <i class="bi bi-{{ $property->tipo === 'torre' ? 'building' : 'house' }}"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $property->direccion }}</h2>
                    <p class="text-sm text-gray-500">{{ ucfirst($property->tipo) }}</p>
                </div>
            </div>
        </div>
        
        <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            @if($property->tipo === 'torre')
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Torre</div>
                    <div class="text-sm font-semibold text-gray-900">{{ $property->torre }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Apartamento</div>
                    <div class="text-sm font-semibold text-gray-900">{{ $property->apartamento }}</div>
                </div>
            @else
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Número de Casa</div>
                    <div class="text-sm font-semibold text-gray-900">{{ $property->casa_numero }}</div>
                </div>
            @endif
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Propietarios</div>
                <div class="text-sm font-semibold text-gray-900">{{ $property->propietarios->count() }} propietario(s)</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Fecha de Registro</div>
                <div class="text-sm font-semibold text-gray-900">{{ $property->created_at->format('d/m/Y') }}</div>
            </div>
        </div>

        <div class="p-4 border-t border-gray-200 flex gap-2 justify-end">
            <a href="{{ route('propiedades.edit', $property) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition-colors">
                <i class="bi bi-pencil"></i>
                Editar
            </a>
        </div>
    </div>

    {{-- Propietarios Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
                <i class="bi bi-people text-indigo-600"></i>
                Propietarios Asignados
            </h3>
            <a href="{{ route('propietarios.create') }}?property_id={{ $property->id }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                <i class="bi bi-plus-lg"></i>
                Agregar Propietario
            </a>
        </div>
        
        @if($property->propietarios->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($property->propietarios as $propietario)
                    <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                                <i class="bi bi-person"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900 text-sm">{{ $propietario->nombre_completo }}</div>
                                <div class="text-xs text-gray-500">{{ $propietario->correo }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('propietarios.show', $propietario) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-colors" title="Ver detalles">
                                <i class="bi bi-eye text-sm"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 px-4">
                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 text-xl mx-auto mb-2">
                    <i class="bi bi-person-slash"></i>
                </div>
                <p class="text-sm text-gray-500">No hay propietarios asignados a esta propiedad</p>
            </div>
        @endif
    </div>
</div>
@endsection
