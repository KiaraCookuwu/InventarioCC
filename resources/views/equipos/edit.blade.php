@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 style="color: #334e68; font-weight: 400;">Editar Equipo</h3>
            <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary" style="border-radius: 12px;">← Cancelar</a>
        </div>

        <form action="{{ route('equipos.update', $equipo->id_equipo) }}" method="POST">
            @csrf
            @method('PUT') 

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-muted">Tipo de Equipo</label>
                    <select name="tipo_equipo" class="form-control form-select" required>
                        <option value="CPU" {{ $equipo->tipo_equipo == 'CPU' ? 'selected' : '' }}>CPU</option>
                        <option value="Laptop" {{ $equipo->tipo_equipo == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                        <option value="Monitor" {{ $equipo->tipo_equipo == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                        <option value="Impresora" {{ $equipo->tipo_equipo == 'Impresora' ? 'selected' : '' }}>Impresora</option>
                        <option value="Periférico" {{ $equipo->tipo_equipo == 'Periférico' ? 'selected' : '' }}>Periférico</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Número de Serie</label>
                    <input type="text" name="num_serie" class="form-control" value="{{ $equipo->num_serie }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Marca</label>
                    <input type="text" name="marca" class="form-control" value="{{ $equipo->marca }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Modelo</label>
                    <input type="text" name="modelo" class="form-control" value="{{ $equipo->modelo }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Estado Actual</label>
                    <select name="estado" class="form-control form-select" required>
                        <option value="Disponible" {{ $equipo->estado == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="En uso" {{ $equipo->estado == 'En uso' ? 'selected' : '' }}>En uso</option>
                        <option value="En mantenimiento" {{ $equipo->estado == 'En mantenimiento' ? 'selected' : '' }}>En mantenimiento</option>
                        <option value="Dado de baja" {{ $equipo->estado == 'Dado de baja' ? 'selected' : '' }}>Dado de baja</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Ubicación Física</label>
                    <select name="ubicacion_id" class="form-control form-select" required>
                        @foreach($ubicaciones as $ubicacion)
                            <option value="{{ $ubicacion->id_ubicacion }}" {{ $equipo->ubicacion_id == $ubicacion->id_ubicacion ? 'selected' : '' }}>
                                {{ $ubicacion->nombre_area }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label text-muted">Características Técnicas</label>
                    <textarea name="caracteristicas" class="form-control" rows="3" required>{{ $equipo->caracteristicas }}</textarea>
                </div>

                <div class="col-12 text-end mt-4">
                    <button type="submit" class="btn btn-soft text-white px-5 py-2" style="border-radius: 12px; font-size: 1.1rem;">
                        Actualizar Equipo
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection