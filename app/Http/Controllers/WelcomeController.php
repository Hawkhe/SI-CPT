<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\Carrera;
use App\Models\TiposProyecto;
use App\Models\User;

class WelcomeController extends Controller
{
    public function index(Request $request)
    {
        $useAdminLTELayout = auth()->check();

        $query = Proyecto::query();

        if ($request->filled('year')) {
            $query->whereYear('fecha_de_publicacion', $request->year);
        }

        $query->whereHas('tipoProyecto', function ($q) {
            $q->where('estado_tipo_proyecto', 1);
        });

        if ($request->filled('tipos_proyecto')) {
            $query->where('tipo_proyecto_id', $request->tipos_proyecto);
        }

        if ($request->filled('search')) {
            $query->where(function ($subQuery) use ($request) {
                $subQuery->where('titulo', 'like', '%' . $request->search . '%')
                         ->orWhere('descripcion', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('carrera_id')) {
            $query->where('carrera_id', $request->carrera_id);
        }

        if ($request->filled('docente_id')) {
            $query->where('docente_tutor_id', $request->docente_id);
        }

        if ($request->filled('estudiante')) {
            $query->whereHas('estudiante', function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->estudiante . '%')
                  ->orWhere('primer_apellido', 'like', '%' . $request->estudiante . '%')
                  ->orWhere('segundo_apellido', 'like', '%' . $request->estudiante . '%');
            });
        }

        $query->orderBy('contador_vistas', 'desc');

       $proyectos = $query->paginate(10);


        $years = Proyecto::selectRaw('YEAR(fecha_de_publicacion) as year')
                         ->distinct()
                         ->pluck('year');

        $carreras = Carrera::all()->keyBy('id');

      $tipos = TiposProyecto::where('estado_tipo_proyecto', 1)->pluck('nombre', 'id');

        $docentes = User::whereHas('roles', function ($q) {
            $q->where('name', 'docente');
        })->orderBy('name')->get();

        $estados = [
            'en desarrollo' => 'En Desarrollo',
            'defendido'     => 'Defendido',
            'publicado'     => 'Publicado',
        ];

        return view('welcome', compact(
            'proyectos',
            'years',
            'carreras',
            'tipos',
            'estados',
            'useAdminLTELayout',
            'docentes'
        ));
    }

    public function incrementarVistas($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $proyecto->increment('contador_vistas');

        return response()->json([
            'success' => true,
            'contador_vistas' => $proyecto->contador_vistas,
        ]);
    }

    public function verProyecto($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $proyecto->increment('contador_vistas');

        $nombreSinExtension = pathinfo($proyecto->documento, PATHINFO_FILENAME);
        $rutaResumen = 'storage/resumenes/' . $nombreSinExtension . '_resumen.pdf';

        return redirect(asset($rutaResumen));
    }
}
