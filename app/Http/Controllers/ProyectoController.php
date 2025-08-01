<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Proyecto;
use App\Models\User;
use App\Models\TiposProyecto;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Auth;



use Barryvdh\DomPDF\Facade\Pdf;



class ProyectoController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tipos_proyecto = TiposProyecto::where('estado_tipo_proyecto', 1)->get();
        $carreras = Carrera::where('estado', 1)->get();
        $query = Proyecto::query();

        if ($request->filled('tipo')) {
            $query->where('tipo_proyecto_id', $request->tipo);
        }

        if ($request->filled('year')) {
            $query->whereYear('fecha_de_publicacion', $request->year);
        }

        if ($user->hasAnyRole(['admin', 'gestor'])) {
            if ($request->filled('carrera')) {
                $query->where('carrera_id', $request->carrera);
            }
            $proyectos = $query->paginate();
        } elseif ($user->hasRole('docente')) {
            $proyectos = $query->where('docente_tutor_id', $user->id)->paginate();
        } else {
            abort(403, 'No autorizado');
        }

        return view('proyecto.index', compact('proyectos', 'tipos_proyecto', 'carreras'))
            ->with('i', (request()->input('page', 1) - 1) * ($proyectos instanceof \Illuminate\Pagination\LengthAwarePaginator ? $proyectos->perPage() : 0));
    }



    public function create()
    {
        $user = auth()->user();
        $isDocente = $user->hasRole('docente');

        if ($isDocente) {
            $carreraIds = $user->carreras->pluck('id')->toArray();

            $estudiantes = Estudiante::whereIn('carrera_id', $carreraIds)->get();
            $docentes = collect([$user]);
        } else {
            $estudiantes = Estudiante::all();
            $docentes = User::role('docente')->get();
        }

        $carreras = Carrera::all();
        $tipos_proyecto = TiposProyecto::where('estado_tipo_proyecto', 1)->get();

        return view('proyecto.create', compact('estudiantes', 'docentes', 'carreras', 'tipos_proyecto', 'isDocente', 'user'));
    }


    public function edit($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $user = auth()->user();
        $isDocente = $user->hasRole('docente');

        $carreras = Carrera::all();

        if ($isDocente) {
            $carreraIds = $user->carreras->pluck('id')->toArray();
            $estudiantes = Estudiante::whereIn('carrera_id', $carreraIds)->get();
            $docentes = collect([$user]);
        } else {
            $estudiantes = Estudiante::all();
            $docentes = User::role('docente')->get();
        }

        $tipos_proyecto = TiposProyecto::where('estado_tipo_proyecto', 1)->get();

        return view('proyecto.edit', compact('proyecto', 'carreras', 'estudiantes', 'docentes', 'tipos_proyecto'));
    }

    public function show($id)
    {
        $proyecto = Proyecto::with('tipoProyecto')->find($id);
        return view('proyecto.show', compact('proyecto'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($request) {
                    $existeIdentico = Proyecto::where('titulo', $value)
                        ->where('carrera_id', $request->carrera_id)
                        ->exists();

                    if ($existeIdentico) {
                        $fail('Este título ya existe para esta carrera. Por favor elija otro.');
                    }

                    $similares = Proyecto::where('titulo', 'like', '%' . $value . '%')
                        ->where('carrera_id', $request->carrera_id)
                        ->take(3)
                        ->pluck('titulo');

                    if ($similares->isNotEmpty()) {
                        $fail('Títulos similares encontrados: ' . $similares->implode(', '));
                    }
                }
            ],
            'descripcion' => 'nullable|string',
            'documento' => 'nullable|file|mimes:pdf|max:10240',
            'estudiante_id' => 'required|exists:estudiantes,id',
            'carrera_id' => 'required|integer|exists:carreras,id',
            'docente_tutor_id' => 'required|numeric|exists:users,id',
            'fecha_de_publicacion' => 'nullable|date',
            'tipo_proyecto_id' => 'required|exists:tipos_proyecto,id',
        ]);

        $data = $request->except(['_token']);
        $data['fecha_de_publicacion'] = $data['fecha_de_publicacion'] ?? now();
        $data['estudiante_id'] = $request->estudiante_id;

        if ($request->hasFile('documento')) {
            $tituloSlug = Str::slug($request->titulo);
            $documentoNombre = $tituloSlug . '.pdf';
            $documentoPath = $request->file('documento')->storeAs('documentos', $documentoNombre, 'public');

            $data['documento'] = $documentoPath;

            $textoExtraido = $this->extraerTextoPDF($documentoPath);
            $resumen = $this->generarResumen($textoExtraido);
            $data['resumen'] = $resumen;
        }
        $proyecto = Proyecto::create($data);

        if (!Storage::exists('public/resumenes')) {
            Storage::makeDirectory('public/resumenes');
        }

        $resumenNombre = Str::slug($proyecto->titulo) . '_resumen.pdf';
        $resumenPath = 'resumenes/' . $resumenNombre;

        PDF::loadView('proyecto.resumen_pdf', ['resumen' => $proyecto->resumen])
            ->save(storage_path('app/public/' . $resumenPath));

        $proyecto->update(['resumen_pdf' => $resumenPath]);

        return redirect()->route('proyectos.index')->with('success', 'Proyecto creado exitosamente.');
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $request->validate([
            'titulo' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($request, $proyecto) {
                    $existeIdentico = Proyecto::where('titulo', $value)
                        ->where('carrera_id', $request->carrera_id)
                        ->where('id', '!=', $proyecto->id)
                        ->exists();

                    if ($existeIdentico) {
                        $fail('Este título ya existe para esta carrera. Por favor elija otro.');
                    }

                    $similares = Proyecto::where('titulo', 'like', '%' . $value . '%')
                        ->where('carrera_id', $request->carrera_id)
                        ->where('id', '!=', $proyecto->id)
                        ->take(3)
                        ->pluck('titulo');

                    if ($similares->isNotEmpty()) {
                        $fail('Títulos similares encontrados: ' . $similares->implode(', '));
                    }
                }
            ],
            'descripcion' => 'required|string',
            'documento' => 'nullable|file|mimes:pdf',
            'estudiante_id' => 'required|string|max:255',
            'carrera_id' => 'required|integer',
            'docente_tutor_id' => 'required|integer',
            'fecha_de_publicacion' => 'nullable|date',
            'tipo_proyecto_id' => 'required|exists:tipos_proyecto,id',
        ]);

        $data = $request->all();
        $data['fecha_de_publicacion'] = $data['fecha_de_publicacion'] ?? now();

        if ($request->hasFile('documento')) {
            $tituloSlug = Str::slug($request->titulo);
            $documentoNombre = $tituloSlug . '.pdf';
            $documentoPath = $request->file('documento')->storeAs('documentos', $documentoNombre, 'public');
            $data['documento'] = $documentoPath;
        } else {
            $documentoPath = $proyecto->documento;
        }

        if ($documentoPath && Storage::disk('public')->exists($documentoPath)) {
            $textoExtraido = $this->extraerTextoPDF($documentoPath);
            $resumen = $this->generarResumen($textoExtraido);
            $data['resumen'] = $resumen;

            if (!Storage::exists('public/resumenes')) {
                Storage::makeDirectory('public/resumenes');
            }

            $resumenNombre = Str::slug($request->titulo) . '_resumen.pdf';
            $resumenPath = 'resumenes/' . $resumenNombre;

            PDF::loadView('proyecto.resumen_pdf', ['resumen' => $resumen])
                ->save(storage_path('app/public/' . $resumenPath));

            $data['resumen_pdf'] = $resumenPath;
        }

        $proyecto->update($data);

        return redirect()->route('proyectos.index')->with('success', 'Proyecto actualizado exitosamente.');
    }


    public function destroy($id)
    {
        Proyecto::find($id)->delete();

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto eliminado exitosamente');
    }

    private function extraerTextoPDF(string $ruta): string
    {
        try {
            $parser = new Parser();
            $documento = $parser->parseFile(storage_path("app/public/{$ruta}"));
            $texto = $documento->getText();

            return trim(preg_replace('/\s+/', ' ', strtolower($texto)));
        } catch (\Exception $e) {
            Log::error("Error al procesar PDF: " . $e->getMessage());
            return '';
        }
    }

    public function generarResumen(string $texto): string
    {
        $apiKey = env('GEMINI_API_KEY');

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}";

        $prompt = "Resume el siguiente texto en el siguiente formato estructurado (sin título adicional): 
        1. DATOS GENERALES DEL PROYECTO (título, autor, tutor, carrera, fecha)
        2. RESUMEN DEL PROYECTO
        3. OBJETIVOS
        - Objetivo general
        - Objetivos específicos (en lista)
        4. METODOLOGÍA
        5. RESULTADOS Y CONCLUSIONES

        Texto: {$texto}";

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'maxOutputTokens' => 1024,
            ]
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, $payload);

        if ($response->successful()) {
            $json = $response->json();
            return $json['candidates'][0]['content']['parts'][0]['text'] ?? 'Resumen no disponible.';
        }

        Log::error('Error en Gemini API', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        return 'Error al generar resumen con IA.';
    }


    public function searchEstudiantes(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:255',
        ]);

        $query = $request->get('query');
        $user = auth()->user();

        if ($user->hasRole('docente')) {
            $estudiantes = Estudiante::with('carrera')
                ->where('nombre', 'like', '%' . $query . '%')
                ->where('carrera_id', $user->carrera_id)
                ->get();
        } else {
            $estudiantes = Estudiante::with('carrera')
                ->where('nombre', 'like', '%' . $query . '%')
                ->get();
        }

        return response()->json($estudiantes);
    }
}
