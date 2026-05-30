@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0" style="color: #334e68; font-weight: 300;">Inventario de Equipos</h2>
        <a href="{{ route('equipos.create') }}" class="btn btn-soft text-decoration-none">+ Agregar Equipo</a>
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover">
            <thead>
                <tr>
                    <th>Marca y Modelo</th>
                    <th>Tipo</th>
                    <th>No. Serie</th>
                    <th>Estado</th>
                    <th>Acciones</th> </tr>
            </thead>
            <tbody>
                @foreach($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->marca }} - {{ $equipo->modelo }}</td>
                    <td><span class="badge bg-light text-dark">{{ $equipo->tipo_equipo }}</span></td>
                    <td class="text-muted">{{ $equipo->num_serie }}</td>
                    <td>
                        <span class="badge" style="background-color: #bcccdc; color: #102a43;">
                            {{ $equipo->estado }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('equipos.show', $equipo->id_equipo) }}" class="btn btn-sm"
                             style="background-color: #f8fafc; color: #334e68; border-radius: 8px; border: 1px solid #cbd5e1;">
                                👁️
                            </a>
                            <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-sm"
                             style="background-color: #e2e8f0; color: #334e68; border-radius: 8px;">
                                ✏️
                            </a>
                            <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST"
                             onsubmit="return confirm('¿Estás seguro de eliminar este equipo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background-color: #fed7d7;
                                 color: #9b2c2c; border-radius: 8px;">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection