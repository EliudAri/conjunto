@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4 flex items-center justify-center">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm max-w-md w-full p-6 text-center">
        <div class="w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 text-3xl mx-auto mb-4">
            <i class="bi bi-exclamation-triangle"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Sin Permisos</h1>
        <p class="text-gray-600 mb-4">Actualmente no tienes permisos asignados para acceder a ninguna sección del sistema. Por favor, contacta al administrador para que te asigne los permisos correspondientes.</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                <i class="bi bi-box-arrow-right"></i>
                Cerrar Sesión
            </button>
        </form>
    </div>
</div>
@endsection
