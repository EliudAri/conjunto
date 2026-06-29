@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-person text-indigo-600"></i>
                Mi Perfil
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Información de tu cuenta</p>
        </div>
    </div>

    {{-- Profile Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-4">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-base font-semibold text-gray-900">Información Personal</h3>
        </div>
        <div class="p-4">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-2xl">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="text-lg font-semibold text-gray-900">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Nombre</div>
                    <div class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Correo Electrónico</div>
                    <div class="text-sm font-semibold text-gray-900">{{ Auth::user()->email }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Fecha de Registro</div>
                    <div class="text-sm font-semibold text-gray-900">{{ Auth::user()->created_at->format('d/m/Y') }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Roles</div>
                    <div class="text-sm font-semibold text-gray-900">
                        @foreach(Auth::user()->roles as $role)
                            <span class="px-2 py-0.5 text-[11px] font-medium {{ $role->name === 'admin' ? 'bg-emerald-100 text-emerald-700' : 'bg-cyan-100 text-cyan-700' }} rounded">{{ ucfirst($role->name) }}</span>
                        @endforeach
                        @if(Auth::user()->roles->count() === 0)
                            <span class="text-gray-500">Sin roles asignados</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-base font-semibold text-gray-900">Acciones</h3>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('¿Estás seguro de que deseas cerrar sesión?');">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                    <i class="bi bi-box-arrow-right"></i>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
