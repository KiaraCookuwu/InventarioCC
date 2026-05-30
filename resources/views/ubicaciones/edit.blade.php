@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 style="color: #334e68; font-weight: 400;">Editar Área</h3>
            <a href="{{ route('ubicaciones.index') }}" class="btn btn-outline-secondary" 
            style="border-radius: 12px;">← Cancelar</a>
        </div>

        <form action="{{ route('ubicaciones.update', $ubicacion->id_ubicacion) }}" method="POST">
            @csrf
            @method('PUT') 

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label text-muted">Nombre del Área</label>
                    <input type="text" name="nombre_area" class="form-control"
                     value="{{ $ubicacion->nombre_area }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label text-muted">Capacidad Máxima</label>
                    <input type="number" name="capacidad" class="form-control" 
                    value="{{ $ubicacion->capacidad }}" required>
                </div>

                <div class="col-12 text-end mt-4">
                    <button type="submit" class="btn btn-soft text-white px-5 py-2"
                     style="border-radius: 12px; font-size: 1.1rem;">
                        Actualizar Área
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection