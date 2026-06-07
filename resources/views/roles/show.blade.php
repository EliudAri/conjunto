@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Detalles del Rol: {{ $role->name }}</h4>
                    <div>
                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-warning">Editar</a>
                        <a href="{{ route('roles.index') }}" class="btn btn-sm btn-secondary">Volver</a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="mb-4">
                        <h5>Información del Rol</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">ID</th>
                                <td>{{ $role->id }}</td>
                            </tr>
                            <tr>
                                <th>Nombre</th>
                                <td>{{ $role->name }}</td>
                            </tr>
                            <tr>
                                <th>Guard</th>
                                <td>{{ $role->guard_name }}</td>
                            </tr>
                            <tr>
                                <th>Fecha de Creación</th>
                                <td>{{ $role->created_at ? $role->created_at->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="mb-4">
                        <h5>Permisos Asignados ({{ $role->permissions->count() }})</h5>
                        @if($role->permissions->count() > 0)
                            <div class="border p-3 rounded" style="max-height: 400px; overflow-y: auto;">
                                <div class="row">
                                    @foreach($role->permissions as $permission)
                                        <div class="col-md-6 mb-2">
                                            <span class="badge bg-info text-wrap" style="font-size: 0.9rem;">
                                                {{ $permission->name }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <p class="text-muted">Este rol no tiene permisos asignados.</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
