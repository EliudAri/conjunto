@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">

    <x-flash-messages />

    <x-page-header
        title="Edición de Propiedad"
        subtitle="Edita la información de la propiedad"
        icon="bi-building"
        :backRoute="route('propiedades.index')"
    />

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('propiedades.update', $property) }}">
            @csrf
            @method('PUT')

            <x-property-type-fields :property="$property" />

            <x-form-actions :cancelRoute="route('propiedades.index')" submitLabel="Actualizar Propiedad" />
        </form>
    </div>
</div>

<script src="{{ asset('js/property-fields.js') }}"></script>
@endsection
