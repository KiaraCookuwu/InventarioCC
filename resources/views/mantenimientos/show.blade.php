@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 style="color: #334e68; font-weight: 400;">Reporte de Servicio Técnico</h3>
            <a href="{{ route('mantenimientos.index') }}" class="btn btn-outline-secondary" 
            style="border-radius: 12px;">← Regresar</a>
        </div>

        <div class="card" style="background-color: rgba(255, 255, 255, 0.8); border: 1px solid #bcccdc;
         border-radius: 16px; padding: 2rem;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0" style="color: #102a43;">Registro de Mantenimiento #{{ $mantenimiento->id_mantenimiento }}</h5>
                <span class="badge" style="background-color: #d9e2ec; color: #102a43; font-size: 1rem;">
                    {{ $mantenimiento->fecha_mantenimiento }}</span>
            </div>
            <hr style="border-color: #bcccdc;">
            
            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <strong class="text-muted d-block">ID del Equipo Atendido:</strong>
                    <span style="color: #334e68; font-size: 1.1rem;">Equipo #{{ $mantenimiento->id_equipo }}</span>
                </div>
                <div class="col-md-6 mb-3">
                    <strong class="text-muted d-block">Tipo de Mantenimiento:</strong>
                    <span style="color: #334e68; font-size: 1.1rem;">{{ $mantenimiento->tipo_mantenimiento }}</span>
                </div>
                
                <div class="col-12 mt-3 mb-3">
                    <strong class="text-muted d-block mb-2">Descripción de la Falla:</strong>
                    <div style="background-color: rgba(255,255,255,0.5); padding: 15px; border-radius: 12px; 
                    border: 1px solid #fed7d7; color: #9b2c2c;">
                        {{ $mantenimiento->descripcion_falla }}
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <strong class="text-muted d-block mb-2">Acciones Realizadas:</strong>
                    <div style="background-color: rgba(255,255,255,0.5); padding: 15px; border-radius: 12px; 
                    border: 1px solid #c6f6d5; color: #276749;">
                        {{ $mantenimiento->acciones_realizadas }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection