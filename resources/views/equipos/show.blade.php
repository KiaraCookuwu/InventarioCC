@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 style="color: #334e68; font-weight: 400;">Detalles del Equipo</h3>
            <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary" style="border-radius: 12px;">← Regresar</a>
        </div>

        <div class="card" style="background-color: rgba(255, 255, 255, 0.8); border: 1px solid #bcccdc; border-radius: 16px; padding: 2rem;">
            <h5 class="mb-3" style="color: #102a43;">{{ $equipo->marca }} - {{ $equipo->modelo }}</h5>
            <hr style="border-color: #bcccdc;">
            
            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <strong class="text-muted d-block">Tipo de Equipo:</strong>
                    <span style="color: #334e68; font-size: 1.1rem;">{{ $equipo->tipo_equipo }}</span>
                </div>
                <div class="col-md-6 mb-3">
                    <strong class="text-muted d-block">Número de Serie:</strong>
                    <span style="color: #334e68; font-size: 1.1rem;">{{ $equipo->num_serie }}</span>
                </div>
                <div class="col-md-6 mb-3">
                    <strong class="text-muted d-block">Estado Actual:</strong>
                    <span class="badge" style="background-color: #bcccdc; color: #102a43; font-size: 1rem;">{{ $equipo->estado }}</span>
                </div>
                <div class="col-md-6 mb-3">
                    <strong class="text-muted d-block">ID Ubicación Asignada:</strong>
                    <span style="color: #334e68; font-size: 1.1rem;">#{{ $equipo->ubicacion_id }}</span>
                </div>
                <div class="col-12 mt-3">
                    <strong class="text-muted d-block mb-2">Características Técnicas:</strong>
                    <div style="background-color: rgba(255,255,255,0.5); padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0;">
                        {{ $equipo->caracteristicas }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection