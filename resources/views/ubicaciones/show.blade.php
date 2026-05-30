@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 style="color: #334e68; font-weight: 400;">Detalles del Área</h3>
            <a href="{{ route('ubicaciones.index') }}" class="btn btn-outline-secondary" 
            style="border-radius: 12px;">← Regresar</a>
        </div>

        <div class="card text-center" style="background-color: rgba(255, 255, 255, 0.8);
         border: 1px solid #bcccdc; border-radius: 16px; padding: 3rem 2rem;">
            <h2 style="color: #102a43; font-weight: 300;">{{ $ubicacion->nombre_area }}</h2>
            <p class="text-muted mt-2">ID de Ubicación: #{{ $ubicacion->id_ubicacion }}</p>
            
            <div class="mt-4">
                <strong class="d-block text-muted mb-2">Capacidad Máxima</strong>
                <span class="badge bg-light text-dark" style="font-size: 1.5rem; padding: 10px 20px;
                 border: 1px solid #e2e8f0;">
                    {{ $ubicacion->capacidad }} equipos
                </span>
            </div>
        </div>

    </div>
</div>
@endsection