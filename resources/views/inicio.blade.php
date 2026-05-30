@extends('layouts.app')

@section('content')
<div class="text-center py-5">
    <h1 class="display-5" style="color: #334e68; font-weight: 300;">
        Bienvenido al Inventario del Centro de Cómputo</h1>
    <p class="text-muted mt-3 mb-5" style="font-size: 1.2rem;">
        Selecciona un módulo en el menú superior para comenzar a administrar el hardware,
         las áreas y los servicios técnicos.</p>
    
    <div class="d-flex justify-content-center gap-4 mt-4">
        <a href="{{ route('equipos.index') }}" class="btn btn-soft text-decoration-none px-4 py-2"
         style="border-radius: 15px; font-size: 1.1rem;">📦 Gestionar Equipos</a>
    </div>
</div>
@endsection