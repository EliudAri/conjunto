@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-plus-circle text-indigo-600"></i>
                Nuevo Cobro
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Crear un nuevo cobro para una propiedad</p>
        </div>
        <a href="{{ route('payments.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">

            <div class="p-4 border-b border-gray-200">
                <label for="concepto" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-file-text mr-1"></i>Concepto
                </label>
                <input type="text" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('concepto') border-red-500 @enderror" id="concepto" name="concepto" value="{{ old('concepto') }}" placeholder="Ej: Cuota de administración mensual" required>
                @error('concepto')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Descripción del cobro (obligatorio)</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="valor" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-currency-dollar mr-1"></i>Valor
                </label>
                <input type="number" step="0.01" min="0.01" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('valor') border-red-500 @enderror" id="valor" name="valor" value="{{ old('valor') }}" placeholder="Ej: 150.00" required>
                @error('valor')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Valor del cobro (debe ser mayor que cero)</div>
            </div>

            <div class="p-4 border-b border-gray-200">
                <label for="fecha_vencimiento" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-calendar mr-1"></i>Fecha de Vencimiento
                </label>
                <input type="date" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('fecha_vencimiento') border-red-500 @enderror" id="fecha_vencimiento" name="fecha_vencimiento" value="{{ old('fecha_vencimiento') }}" required>
                @error('fecha_vencimiento')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Fecha límite de pago (obligatoria, debe ser posterior a hoy)</div>
            </div>

            <div class="p-4 border-b border-gray-200 bg-indigo-50">
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="cobro_masivo" name="cobro_masivo" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ old('cobro_masivo') ? 'checked' : '' }}>
                    <label for="cobro_masivo" class="text-sm font-semibold text-gray-700 cursor-pointer">
                        <i class="bi bi-people mr-1"></i>Asignar a todos los propietarios
                    </label>
                </div>
                <div class="mt-1 text-xs text-gray-600">Útil para cuotas de administración, extraordinarias u otros cobros generales que aplican a todo el conjunto residencial.</div>
            </div>

            <div class="p-4 border-b border-gray-200 bg-amber-50">
                <div class="flex items-center gap-3 mb-3">
                    <input type="checkbox" id="genera_interes" name="genera_interes" class="w-4 h-4 text-amber-600 border-gray-300 rounded focus:ring-amber-500" {{ old('genera_interes') ? 'checked' : '' }} onchange="toggleInteres()">
                    <label for="genera_interes" class="text-sm font-semibold text-gray-700 cursor-pointer">
                        <i class="bi bi-percent mr-1"></i>Generar intereses por mora
                    </label>
                </div>
                <div class="mt-1 text-xs text-gray-600 mb-3">Aplicable solo para cuotas de administración. Los cobros extraordinarios no generan intereses.</div>
                
                <div id="interes_fields" class="hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="tipo_interes" class="block text-sm font-semibold text-gray-700 mb-2">
                                Tipo de interés
                            </label>
                            <select class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none @error('tipo_interes') border-red-500 @enderror" id="tipo_interes" name="tipo_interes" onchange="toggleValorInteres()">
                                <option value="">Seleccione tipo...</option>
                                <option value="monto" {{ old('tipo_interes') === 'monto' ? 'selected' : '' }}>Monto fijo por día</option>
                                <option value="porcentaje" {{ old('tipo_interes') === 'porcentaje' ? 'selected' : '' }}>Porcentaje del valor</option>
                            </select>
                            @error('tipo_interes')
                                <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                            @enderror
                        </div>
                        <div id="valor_interes_container">
                            <label for="valor_interes" class="block text-sm font-semibold text-gray-700 mb-2">
                                <span id="valor_interes_label">Valor del interés</span>
                            </label>
                            <input type="number" step="0.01" min="0" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none @error('valor_interes') border-red-500 @enderror" id="valor_interes" name="valor_interes" value="{{ old('valor_interes') }}">
                            @error('valor_interes')
                                <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                            @enderror
                            <div class="mt-1 text-xs text-gray-500" id="valor_interes_hint">Monto fijo que se cobrará por cada día de mora</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 border-b border-gray-200" id="property_selector">
                <label for="property_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="bi bi-house mr-1"></i>Propiedad
                </label>
                <select class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none @error('property_id') border-red-500 @enderror" id="property_id" name="property_id">
                    <option value="">Seleccione una propiedad</option>
                    @foreach($propiedades as $property)
                        <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
                            {{ $property->direccion }} - {{ $property->propietarios->first()->nombre_completo ?? 'Sin propietario' }}
                        </option>
                    @endforeach
                </select>
                @error('property_id')
                    <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                @enderror
                <div class="mt-1 text-xs text-gray-500">Seleccione la propiedad a la que se le cobrará (solo propiedades activas)</div>
            </div>

            <div class="p-4 flex gap-2 justify-end">
                <a href="{{ route('payments.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="bi bi-x-circle"></i>
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-check-circle"></i>
                    Crear Cobro
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cobroMasivo = document.getElementById('cobro_masivo');
        const propertySelector = document.getElementById('property_selector');
        const propertySelect = document.getElementById('property_id');
        const generaInteres = document.getElementById('genera_interes');
        const interesFields = document.getElementById('interes_fields');
        const tipoInteres = document.getElementById('tipo_interes');
        
        // Inicializar estado cobro masivo
        if (cobroMasivo.checked) {
            propertySelector.style.display = 'none';
            propertySelect.removeAttribute('required');
        }
        
        // Inicializar estado intereses
        if (generaInteres.checked) {
            interesFields.classList.remove('hidden');
            toggleValorInteres();
        }
        
        cobroMasivo.addEventListener('change', function() {
            if (this.checked) {
                propertySelector.style.display = 'none';
                propertySelect.removeAttribute('required');
            } else {
                propertySelector.style.display = 'block';
                propertySelect.setAttribute('required', 'required');
            }
        });
    });

    function toggleInteres() {
        const generaInteres = document.getElementById('genera_interes');
        const interesFields = document.getElementById('interes_fields');
        
        if (generaInteres.checked) {
            interesFields.classList.remove('hidden');
            toggleValorInteres();
        } else {
            interesFields.classList.add('hidden');
        }
    }

    function toggleValorInteres() {
        const tipoInteres = document.getElementById('tipo_interes');
        const label = document.getElementById('valor_interes_label');
        const hint = document.getElementById('valor_interes_hint');
        
        if (tipoInteres.value === 'monto') {
            label.textContent = 'Monto por día';
            hint.textContent = 'Monto fijo que se cobrará por cada día de mora';
        } else if (tipoInteres.value === 'porcentaje') {
            label.textContent = 'Porcentaje (%)';
            hint.textContent = 'Porcentaje del valor que se aplicará por cada día de mora';
        } else {
            label.textContent = 'Valor del interés';
            hint.textContent = 'Seleccione el tipo de interés para ver la descripción';
        }
    }
</script>
@endsection
