<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Carrera;
use Illuminate\Http\Request;
use App\Http\Requests\EstudianteRequest;
use Illuminate\Support\Facades\Auth;
use App\Imports\EstudiantesImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\HeadingRowImport;

class EstudianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Estudiante::query();

        if ($user->hasRole('docente')) {
            $carreraIds = $user->carreras->pluck('id')->toArray();
            $query->whereIn('carrera_id', $carreraIds);
        }

        if ($user->hasRole('admin') || $user->hasRole('personal_ad')) {
            if ($request->filled('filtro_carrera')) {
                $query->where('carrera_id', $request->input('filtro_carrera'));
            }
        }
        if ($request->filled('filtro_anio')) {
            $query->where('anio_egreso', $request->input('filtro_anio'));
        }

        $estudiantes = $query->with('carrera')->paginate();

        $carreras = ($user->hasRole('admin') || $user->hasRole('personal_ad'))
            ? Carrera::all()
            : collect();

        return view('estudiante.index', compact('estudiantes', 'carreras'))
            ->with('i', (request()->input('page', 1) - 1) * $estudiantes->perPage());
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $estudiante = new Estudiante();
        $carreras = Carrera::all();
        return view('estudiante.create', compact('estudiante', 'carreras'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EstudianteRequest $request)
    {

        Estudiante::create($request->validated());

        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante creado exitosamente.');
    }

    public function update(EstudianteRequest $request, Estudiante $estudiante)
    {
        $estudiante->update($request->validated());

        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante actualizado exitosamente');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $estudiante = Estudiante::find($id);

        return view('estudiante.show', compact('estudiante'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $estudiante = Estudiante::find($id);
        $carreras = Carrera::all();
        return view('estudiante.edit', compact('estudiante', 'carreras'));
    }

    /**
     * Update the specified resource in storage.
     */


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Estudiante::find($id)->delete();

        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante eliminado exitosamente');
    }
    public function importForm()
    {
        $carreras = Carrera::all();
        return view('estudiante.import', compact('carreras'));
    }

    /**
     * Procesa la importación de estudiantes desde Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls,csv|max:5120',
            'carrera_id' => 'required|exists:carreras,id'
        ]);

        try {
            $import = new EstudiantesImport($request->carrera_id);
            Excel::import($import, $request->file('archivo'));

            $importedCount = $import->getImportedCount();

            if ($importedCount === 0) {
                return redirect()->back()
                    ->with('error', 'No se importaron estudiantes. Verifica que:
                - El archivo tenga al menos 6 columnas
                - La 4ta columna contenga primer apellido
                - La 6ta columna contenga nombre')
                    ->withInput();
            }

            return redirect()->route('estudiantes.index')
                ->with('success', "¡Importación exitosa! Se agregaron {$importedCount} estudiantes.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al importar: ' . $e->getMessage())
                ->withInput();
        }
    }
}
