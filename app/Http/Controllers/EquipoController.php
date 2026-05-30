<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Ubicacion;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::all();

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $ubicaciones = Ubicacion::all();
        
        return view('equipos.create', compact('ubicaciones'));
    }

    public function store(Request $request)
    {
        Equipo::create($request->all());
        return redirect()->route('equipos.index');
    }

    public function show(string $id)
    {
        $equipo = Equipo::find($id);
        return view('equipos.show', compact('equipo'));
    }

    public function edit(string $id)
    {
        $equipo = Equipo::find($id);
        $ubicaciones = Ubicacion::all();
        return view('equipos.edit', compact('equipo', 'ubicaciones'));
    }

    public function update(Request $request, string $id)
    {
        $equipo = Equipo::find($id);
        $equipo->update($request->all());
        
        return redirect()->route('equipos.index');
    }

    public function destroy(string $id)
    {
        Equipo::find($id)->delete();
        return redirect()->route('equipos.index');
    }
}
