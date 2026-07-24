@extends('layouts.dashboard')

@section('title', 'Listado de Servicios')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Listado de Servicios</h5>
        <a href="{{ route('servicios.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus me-1"></i>Nuevo Servicio
        </a>
    </div>
    <div class="card-body">
        @if($servicios->isEmpty())
            <div class="text-center py-4">
                <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                <p class="text-muted">No hay servicios registrados aún.</p>
                <a href="{{ route('servicios.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Crear primer servicio
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Servicio</th>
                            <th>Precio</th>
                            <th>Duración</th>
                            <th>Estado</th>
                            <th>Registrado por</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($servicios as $servicio)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $servicio->nombre }}</strong>
                                    @if($servicio->descripcion)
                                        <br><small class="text-muted">{{ Str::limit($servicio->descripcion, 50) }}</small>
                                    @endif
                                </td>
                                <td>${{ number_format($servicio->precio, 2) }}</td>
                                <td>{{ $servicio->duracion_estimada }} min</td>
                                <td>
                                    <span class="badge bg-{{ $servicio->estado === 'activo' ? 'success' : ($servicio->estado === 'inactivo' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($servicio->estado) }}
                                    </span>
                                </td>
                                <td>
                                    <i class="fas fa-user text-primary me-1"></i>
                                    {{ $servicio->user->name }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('servicios.edit', $servicio) }}" 
                                       class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('servicios.destroy', $servicio) }}" 
                                          method="POST" class="d-inline" 
                                          onsubmit="return confirm('¿Estás seguro de eliminar este servicio?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection