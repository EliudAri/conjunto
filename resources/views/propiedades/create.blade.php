@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">

    <x-flash-messages />

    <x-page-header
        title="Creación de Propiedades"
        subtitle="Crea una nueva propiedad para el conjunto"
        icon="bi-building"
        :backRoute="route('propiedades.index')"
    />

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('propiedades.store') }}">
            @csrf
            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">

            <x-property-type-fields />

            <x-form-actions :cancelRoute="route('propiedades.index')" submitLabel="Guardar Propiedad" />
        </form>
    </div>
</div>

<script src="{{ asset('js/property-fields.js') }}"></script>
@endsection
