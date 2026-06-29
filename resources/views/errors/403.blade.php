@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4 flex items-center justify-center">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm max-w-md w-full p-6 text-center">
        <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center text-red-600 text-3xl mx-auto mb-4">
            <i class="bi bi-x-circle"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Acceso Denegado</h1>
        <p class="text-gray-600 mb-4">No tienes permisos para acceder a esta página. Contacta al administrador si crees que esto es un error.</p>
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver al inicio
        </a>
    </div>
</div>
@endsection
