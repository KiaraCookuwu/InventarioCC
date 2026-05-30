<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mantenimiento;
use App\Models\Equipo;

class MantenimientoController extends Controller
{

    public function index()
    {
        $mantenimientos = Mantenimiento::all();
        return view('mantenimientos.index', compact('mantenimientos'));
    }

    public function create()
    {
        $equipos = Equipo::all();
        
        return view('mantenimientos.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        Mantenimiento::create($request->all());
        return redirect()->route('mantenimientos.index');
    }

    public function show(string $id)
    {
        $mantenimiento = Mantenimiento::find($id);
        return view('mantenimientos.show', compact('mantenimiento'));
    }

    public function edit(string $id)
    {
        $mantenimiento = Mantenimiento::find($id);
        $equipos = Equipo::all();
        
        return view('mantenimientos.edit', compact('mantenimiento', 'equipos'));
    }

    public function update(Request $request, string $id)
    {
        $mantenimiento = Mantenimiento::find($id);
        $mantenimiento->update($request->all());
        
        return redirect()->route('mantenimientos.index');
    }

    public function destroy(string $id)
    {
        Mantenimiento::find($id)->delete();
        return redirect()->route('mantenimientos.index');
    }
}
