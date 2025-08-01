<?php

namespace App\Http\Controllers;

use App\Models\TiposProyecto;
use Illuminate\Http\Request;

class TiposProyectoController extends Controller
{
    public function index()
    {
        $tiposProyectos = TiposProyecto::all();
        return view('tipos-proyecto.index', compact('tiposProyectos'));
    }

    public function create()
    {
        $tipoProyecto = new TiposProyecto();
        return view('tipos-proyecto.create', compact('tipoProyecto'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'requisitos' => 'nullable|string',
            'estructura_documento' => 'nullable|string',
        ]);

        TiposProyecto::create($request->all());

        return redirect()->route('tipos-proyecto.index')
            ->with('success', 'Tipo de proyecto creado exitosamente.');
    }

    public function show($id)
    {
        $tipoProyecto = TiposProyecto::findOrFail($id);
        return view('tipos-proyecto.show', compact('tipoProyecto'));
    }

    public function edit($id)
    {
        $tipoProyecto = TiposProyecto::findOrFail($id);
        return view('tipos-proyecto.edit', compact('tipoProyecto'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'requisitos' => 'nullable|string',
            'estructura_documento' => 'nullable|string',
        ]);

        $tipoProyecto = TiposProyecto::findOrFail($id);
        $tipoProyecto->update($request->all());

        return redirect()->route('tipos-proyecto.index')
            ->with('success', 'Tipo de proyecto actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $tipoProyecto = TiposProyecto::findOrFail($id);
        $tipoProyecto->delete();

        return redirect()->route('tipos-proyecto.index')
            ->with('success', 'Tipo de proyecto eliminado exitosamente.');
    }

    public function activar($id)
    {
        $tipoProyecto = TiposProyecto::findOrFail($id);
        $tipoProyecto->estado_tipo_proyecto = 1;
        $tipoProyecto->save();

        return redirect()->route('tipos-proyecto.index')
            ->with('success', 'Tipo de proyecto activado exitosamente.');
    }

    public function desactivar($id)
    {
        $tipoProyecto = TiposProyecto::findOrFail($id);
        $tipoProyecto->estado_tipo_proyecto = 0;
        $tipoProyecto->save();

        return redirect()->route('tipos-proyecto.index')
            ->with('success', 'Tipo de proyecto desactivado exitosamente.');
    }
}
