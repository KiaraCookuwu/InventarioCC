@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0" style="color: #334e68; font-weight: 300;">Bitácora de Mantenimientos</h2>
        <a href="{{ route('mantenimientos.create') }}" class="btn btn-soft text-decoration-none">+ Registrar Servicio</a>
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Equipo (ID)</th>
                    <th>Tipo de Mantenimiento</th>
                    <th>Falla Reportada</th>
                    <th>Acciones</th> </tr>
            </thead>
            <tbody>
                @foreach($mantenimientos as $mantenimiento)
                <tr>
                    <td class="text-muted">{{ $mantenimiento->fecha_mantenimiento }}</td>
                    <td style="font-weight: 500;">Equipo #{{ $mantenimiento->id_equipo }}</td>
                    <td>
                        <span class="badge" style="background-color: #d9e2ec; color: #102a43;">
                            {{ $mantenimiento->tipo_mantenimiento }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ Str::limit($mantenimiento->descripcion_falla, 40) }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('mantenimientos.show', $mantenimiento->id_mantenimiento) }}" class="btn btn-sm" style="background-color: #f8fafc; color: #334e68; border-radius: 8px; border: 1px solid #cbd5e1;">
                                👁️
                            </a>
                            <a href="{{ route('mantenimientos.edit', $mantenimiento->id_mantenimiento) }}" class="btn btn-sm" style="background-color: #e2e8f0; color: #334e68; border-radius: 8px;">
                                ✏️
                            </a>
                            <form action="{{ route('mantenimientos.destroy', $mantenimiento->id_mantenimiento) }}" method="POST" onsubmit="return confirm('¿Estás seguro de borrar este registro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background-color: #fed7d7; color: #9b2c2c; border-radius: 8px;">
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