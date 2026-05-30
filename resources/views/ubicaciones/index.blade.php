@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0" style="color: #334e68; font-weight: 300;">Áreas del Centro de Cómputo</h2>
        <a href="{{ route('ubicaciones.create') }}" class="btn btn-soft text-decoration-none">
            + Agregar Ubicación</a>
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre del Área</th>
                    <th>Capacidad Máxima</th>
                    <th>Acciones</th> </tr>
            </thead>
            <tbody>
                @foreach($ubicaciones as $ubicacion)
                <tr>
                    <td class="text-muted">#{{ $ubicacion->id_ubicacion }}</td>
                    <td style="font-weight: 500; color: #486581;">{{ $ubicacion->nombre_area }}</td>
                    <td><span class="badge bg-light text-dark">{{ $ubicacion->capacidad }} equipos</span></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('ubicaciones.show', $ubicacion->id_ubicacion) }}" class="btn btn-sm"
                             style="background-color: #f8fafc; color: #334e68; border-radius: 8px; border: 1px solid #cbd5e1;">
                                👁️
                            </a>
                            <a href="{{ route('ubicaciones.edit', $ubicacion->id_ubicacion) }}" class="btn btn-sm"
                             style="background-color: #e2e8f0; color: #334e68; border-radius: 8px;">
                                ✏️
                            </a>
                            <form action="{{ route('ubicaciones.destroy', $ubicacion->id_ubicacion) }}" method="POST"
                             onsubmit="return confirm('¿Estás seguro de eliminar esta ubicación?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background-color: #fed7d7; color: #9b2c2c;
                                 border-radius: 8px;">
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