@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 style="color: #334e68; font-weight: 400;">Registrar Nuevo Equipo</h3>
            <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary" style="border-radius: 12px;">← Cancelar</a>
        </div>

        <form action="{{ route('equipos.store') }}" method="POST">
            @csrf <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-muted">Tipo de Equipo</label>
                    <select name="tipo_equipo" class="form-control form-select" required>
                        <option value="" disabled selected>Seleccione una opción...</option>
                        <option value="CPU">CPU</option>
                        <option value="Laptop">Laptop</option>
                        <option value="Monitor">Monitor</option>
                        <option value="Impresora">Impresora</option>
                        <option value="Periférico">Periférico</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Número de Serie (Único)</label>
                    <input type="text" name="num_serie" class="form-control" placeholder="Ej. SN-102938" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Marca</label>
                    <input type="text" name="marca" class="form-control" placeholder="Ej. Dell, HP, Lenovo" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Modelo</label>
                    <input type="text" name="modelo" class="form-control" placeholder="Ej. OptiPlex 3080" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Estado Actual</label>
                    <select name="estado" class="form-control form-select" required>
                        <option value="Disponible" selected>Disponible</option>
                        <option value="En uso">En uso</option>
                        <option value="En mantenimiento">En mantenimiento</option>
                        <option value="Dado de baja">Dado de baja</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Ubicación Física</label>
                    <select name="ubicacion_id" class="form-control form-select" required>
                        <option value="" disabled selected>Seleccione un área...</option>
                        @foreach($ubicaciones as $ubicacion)
                            <option value="{{ $ubicacion->id_ubicacion }}">
                                {{ $ubicacion->nombre_area }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label text-muted">Características Técnicas</label>
                    <textarea name="caracteristicas" class="form-control" rows="3" placeholder="Ej. 16GB RAM, Procesador Core i7, 512GB SSD..." required></textarea>
                </div>

                <div class="col-12 text-end mt-4">
                    <button type="submit" class="btn btn-soft text-white px-5 py-2" style="border-radius: 12px;
                     font-size: 1.1rem;">
                        Guardar Equipo
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection