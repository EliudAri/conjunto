@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-person text-indigo-600"></i>
                Detalles del Usuario
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Información detallada del usuario</p>
        </div>
        <a href="{{ route('usuarios.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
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
                    <h2 class="text-lg font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                </div>
            </div>
        </div>
        
        <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Nombre</div>
                <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Email</div>
                <div class="text-sm font-semibold text-gray-900">{{ $user->email }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Rol</div>
                <div class="text-sm font-semibold text-gray-900">
                    @foreach($user->roles as $role)
                        <span class="px-2 py-0.5 text-[11px] font-medium {{ $role->name === 'admin' ? 'bg-emerald-100 text-emerald-700' : 'bg-cyan-100 text-cyan-700' }} rounded">{{ ucfirst($role->name) }}</span>
                    @endforeach
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Fecha de Registro</div>
                <div class="text-sm font-semibold text-gray-900">{{ $user->created_at->format('d/m/Y H:i') }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Última Actualización</div>
                <div class="text-sm font-semibold text-gray-900">{{ $user->updated_at->format('d/m/Y H:i') }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Email Verificado</div>
                <div class="text-sm font-semibold text-gray-900">
                    @if($user->email_verified_at)
                        <span class="px-2 py-0.5 text-[11px] font-medium bg-emerald-100 text-emerald-700 rounded">Sí</span>
                    @else
                        <span class="px-2 py-0.5 text-[11px] font-medium bg-red-100 text-red-700 rounded">No</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-4 border-t border-gray-200 flex gap-2 justify-end">
            <a href="{{ route('usuarios.edit', $user) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition-colors">
                <i class="bi bi-pencil"></i>
                Editar
            </a>
        </div>
    </div>

    {{-- Propietario Information Card --}}
    @if($user->propietario)
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
                <i class="bi bi-person-badge text-indigo-600"></i>
                Información del Propietario
            </h3>
        </div>
        
        <div class="p-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-cyan-100 flex items-center justify-center text-xl text-cyan-600">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">{{ $user->propietario->nombre_completo }}</div>
                    <div class="text-sm text-gray-500">{{ $user->propietario->correo }}</div>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('propietarios.show', $user->propietario) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg hover:bg-indigo-200 transition-colors">
                    <i class="bi bi-eye"></i>
                    Ver detalles del propietario
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
