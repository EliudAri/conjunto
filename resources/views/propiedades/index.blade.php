@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-building text-indigo-600"></i>
                Gestión de Propiedades
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Administra las propiedades del conjunto</p>
        </div>
        <a href="{{ route('propiedades.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
            <i class="bi bi-plus-lg"></i>
            Nueva Propiedad
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-4">
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Total</div>
                <div class="text-lg font-bold text-gray-900">{{ $propiedades->count() }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center text-cyan-600">
                <i class="bi bi-building-exclamation"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Torres</div>
                <div class="text-lg font-bold text-gray-900">{{ $propiedades->where('tipo', 'torre')->count() }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                <i class="bi bi-house"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Casas</div>
                <div class="text-lg font-bold text-gray-900">{{ $propiedades->where('tipo', 'casa')->count() }}</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        @if($propiedades->count() > 0)
            {{-- Search --}}
            <div class="p-3 border-b border-gray-200 flex flex-col sm:flex-row gap-3 justify-between items-start sm:items-center">
                <div class="relative flex-1 max-w-md">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" placeholder="Buscar propiedades..." id="searchProperties" class="w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
                <span class="text-xs text-gray-500">{{ $propiedades->count() }} propiedad(es) encontrada(s)</span>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full" id="propiedadesTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-tag mr-1"></i>Tipo
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-geo-alt mr-1"></i>Dirección
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-people mr-1"></i>Propietarios
                            </th>
                            <th class="text-right px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($propiedades as $property)
                            <tr class="property-row hover:bg-gray-50 transition-colors" data-property-address="{{ strtolower($property->direccion) }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg {{ $property->tipo === 'torre' ? 'bg-cyan-100 text-cyan-600' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center text-sm">
                                            <i class="bi bi-{{ $property->tipo === 'torre' ? 'building' : 'house' }}"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 text-sm">{{ ucfirst($property->tipo) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $property->direccion }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-2 py-0.5 text-[11px] font-medium bg-indigo-100 text-indigo-700 rounded">{{ $property->propietarios->count() }}</span>
                                        <span class="text-xs text-gray-500">propietario(s)</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('propiedades.show', $property) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-colors" title="Ver detalles">
                                            <i class="bi bi-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('propiedades.edit', $property) }}" class="p-1.5 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded transition-colors" title="Editar">
                                            <i class="bi bi-pencil text-sm"></i>
                                        </a>
                                        <form action="{{ route('propiedades.destroy', $property) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar esta propiedad? Esta acción no se puede deshacer.')">
                                                <i class="bi bi-trash text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-12 px-4">
                <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 text-2xl mx-auto mb-3">
                    <i class="bi bi-building-slash"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">No hay propiedades creadas</h3>
                <p class="text-sm text-gray-500 mb-4">Comienza creando tu primera propiedad para gestionar el conjunto.</p>
                <a href="{{ route('propiedades.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-plus-lg"></i>
                    Crear Propiedad
                </a>
            </div>
        @endif
    </div>
</div>

<script>
    document.getElementById('searchProperties').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('.property-row');
        
        rows.forEach(row => {
            const propertyAddress = row.getAttribute('data-property-address');
            if (propertyAddress.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
