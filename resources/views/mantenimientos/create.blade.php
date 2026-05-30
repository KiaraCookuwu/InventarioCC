@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 style="color: #334e68; font-weight: 400;">Registrar Servicio Técnico</h3>
            <a href="{{ route('mantenimientos.index') }}" class="btn btn-outline-secondary" style="border-radius: 12px;">← Cancelar</a>
        </div>

        <form action="{{ route('mantenimientos.store') }}" method="POST">
            @csrf 

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-muted">Seleccionar Equipo</label>
                    <select name="id_equipo" class="form-control form-select" required>
                        <option value="" disabled selected>Elija un equipo...</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id_equipo }}">
                                {{ $equipo->marca }} {{ $equipo->modelo }} (SN: {{ $equipo->num_serie }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Tipo de Mantenimiento</label>
                    <select name="tipo_mantenimiento" class="form-control form-select" required>
                        <option value="" disabled selected>Seleccione el tipo...</option>
                        <option value="Preventivo">Preventivo (Limpieza, actualización)</option>
                        <option value="Correctivo">Correctivo (Reparación de falla)</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Fecha del Servicio</label>
                    <input type="date" name="fecha_mantenimiento" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label text-muted">Descripción de la Falla</label>
                    <textarea name="descripcion_falla" class="form-control" rows="2" 
                    placeholder="Describa el problema reportado..." required></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label text-muted">Acciones Realizadas</label>
                    <textarea name="acciones_realizadas" class="form-control" rows="3" 
                    placeholder="Detalle las reparaciones o configuraciones aplicadas..." required></textarea>
                </div>

                <div class="col-12 text-end mt-4">
                    <button type="submit" class="btn btn-soft text-white px-5 py-2" style="border-radius:
                     12px; font-size: 1.1rem;">
                        Guardar Bitácora
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection