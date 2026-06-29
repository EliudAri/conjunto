@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="bi bi-people text-indigo-600"></i>
                Gestión de Propietarios
            </h1>
            <p class="text-sm text-gray-500 mt-0.5">Administra los propietarios del conjunto</p>
        </div>
        <a href="{{ route('propietarios.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
            <i class="bi bi-plus-lg"></i>
            Nuevo Propietario
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-4">
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Total</div>
                <div class="text-lg font-bold text-gray-900">{{ $propietarios->count() }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center text-cyan-600">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Torres</div>
                <div class="text-lg font-bold text-gray-900">{{ $propietarios->where('property.tipo', 'torre')->count() }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                <i class="bi bi-house"></i>
            </div>
            <div>
                <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Casas</div>
                <div class="text-lg font-bold text-gray-900">{{ $propietarios->where('property.tipo', 'casa')->count() }}</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        @if($propietarios->count() > 0)
            {{-- Search --}}
            <div class="p-3 border-b border-gray-200 flex flex-col sm:flex-row gap-3 justify-between items-start sm:items-center">
                <div class="relative flex-1 max-w-md">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" placeholder="Buscar propietarios..." id="searchPropietarios" class="w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
                <span class="text-xs text-gray-500">{{ $propietarios->count() }} propietario(s) encontrado(s)</span>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full" id="propietariosTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-person mr-1"></i>Nombre
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-telephone mr-1"></i>Teléfono
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-envelope mr-1"></i>Correo
                            </th>
                            <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                                <i class="bi bi-building mr-1"></i>Propiedad
                            </th>
                            <th class="text-right px-4 py-2.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($propietarios as $propietario)
                            <tr class="propietario-row hover:bg-gray-50 transition-colors" data-propietario-name="{{ strtolower($propietario->nombre_completo) }}" data-propietario-email="{{ strtolower($propietario->correo) }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-sm">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 text-sm">{{ $propietario->nombre_completo }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $propietario->telefono }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-900">{{ $propietario->correo }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        @if($propietario->property)
                                            <span class="px-2 py-0.5 text-[11px] font-medium {{ $propietario->property->tipo === 'torre' ? 'bg-cyan-100 text-cyan-700' : 'bg-emerald-100 text-emerald-700' }} rounded">{{ $propietario->property->direccion }}</span>
                                        @else
                                            <span class="px-2 py-0.5 text-[11px] font-medium bg-gray-100 text-gray-700 rounded">Sin propiedad asignada</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('propietarios.show', $propietario) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-colors" title="Ver detalles">
                                            <i class="bi bi-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('propietarios.edit', $propietario) }}" class="p-1.5 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded transition-colors" title="Editar">
                                            <i class="bi bi-pencil text-sm"></i>
                                        </a>
                                        <form action="{{ route('propietarios.destroy', $propietario) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="form_token" value="{{ md5(uniqid(rand(), true)) }}">
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar este propietario? Esta acción no se puede deshacer.')">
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
                    <i class="bi bi-people-slash"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">No hay propietarios registrados</h3>
                <p class="text-sm text-gray-500 mb-4">Comienza registrando tu primer propietario para gestionar el conjunto.</p>
                <a href="{{ route('propietarios.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-plus-lg"></i>
                    Crear Propietario
                </a>
            </div>
        @endif
    </div>
</div>

<script>
    document.getElementById('searchPropietarios').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('.propietario-row');
        
        rows.forEach(row => {
            const propietarioName = row.getAttribute('data-propietario-name');
            const propietarioEmail = row.getAttribute('data-propietario-email');
            if (propietarioName.includes(searchValue) || propietarioEmail.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
