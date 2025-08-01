<?php

namespace App\Http\Controllers;

use App\Models\DocenteCarrera;
use App\Models\Carrera;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\DocenteCarreraRequest;
use Spatie\Permission\Models\Role;

class DocenteCarreraController extends Controller
{
    /**
     * Muestra una lista de los docentes por carrera.
     */
    public function index(Request $request)
    {

        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('gestor')) {
            abort(403, 'No tienes permisos para acceder a esta página.');
        }

        $carreraId = $request->get('carrera_id');
        $docenteCarreras = DocenteCarrera::with('user', 'carrera')
            ->when($carreraId, function ($query, $carreraId) {
                return $query->where('carrera_id', $carreraId);
            })
            ->paginate(10);

        $carreras = Carrera::all();

        return view('docente-carrera.index', compact('docenteCarreras', 'carreras'));
    }

    /**
     * Muestra el formulario para crear un nuevo registro.
     */
    public function create()
    {
        $docenteCarrera = new DocenteCarrera();
        $usuarios = User::role('docente')->get(); // Solo usuarios con el rol 'docente'
        $carreras = Carrera::all();

        return view('docente-carrera.create', compact('docenteCarrera', 'usuarios', 'carreras'));
    }

    /**
     * Almacena un nuevo registro en la base de datos.
     */
    public function store(DocenteCarreraRequest $request)
    {
        // Aquí ya se han validado los datos del formulario
        DocenteCarrera::create($request->validated());

        return redirect()->route('docente-carreras.index')
            ->with('success', 'DocenteCarrera created successfully.');
    }

    /**
     * Muestra un registro específico.
     */
    public function show($id)
    {
        $docenteCarrera = DocenteCarrera::with(['user', 'carrera'])->findOrFail($id);

        return view('docente-carrera.show', compact('docenteCarrera'));
    }

    /**
     * Muestra el formulario para editar un registro específico.
     */
    public function edit($id)
    {
        $docenteCarrera = DocenteCarrera::findOrFail($id);
        $usuarios = User::role('docente')->get(); // Solo docentes
        $carreras = Carrera::all();

        return view('docente-carrera.edit', compact('docenteCarrera', 'usuarios', 'carreras'));
    }
    /**
     * Actualiza un registro en la base de datos.
     */
    public function update(DocenteCarreraRequest $request, DocenteCarrera $docenteCarrera)
    {
        // Aquí ya se han validado los datos del formulario
        $docenteCarrera->update($request->validated());

        return redirect()->route('docente-carreras.index')
            ->with('success', 'DocenteCarrera updated successfully');
    }

    /**
     * Elimina un registro de la base de datos.
     */
    public function destroy($id)
    {
        DocenteCarrera::findOrFail($id)->delete();

        return redirect()->route('docente-carreras.index')
            ->with('success', 'Registro eliminado correctamente.');
    }
}
