<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Http\Requests\CarreraRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarreraController extends Controller
{
    public function index()
    {

         if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('gestor')) {
            abort(403, 'No tienes permisos para acceder a esta página.');
        }

        $carreras = Carrera::paginate();
        return view('carrera.index', compact('carreras'))
            ->with('i', (request()->input('page', 1) - 1) * $carreras->perPage());
    }

    public function create()
    {
        $carrera = new Carrera(); 
        return view('carrera.create', compact('carrera'));
    }    

    public function store(CarreraRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('imagen')) {
            $nombreLimpio = preg_replace('/[^A-Za-z0-9\-]/', '_', $data['nombre']);
            $imagenNombre = $nombreLimpio . '_' . time() . '.' . $request->file('imagen')->getClientOriginalExtension();
            
            $request->file('imagen')->move(public_path('images'), $imagenNombre);

            $data['imagen'] = 'images/' . $imagenNombre;
        }
        Carrera::create($data);
        return redirect()->route('carreras.index')->with('success', 'Carrera creada con éxito.');
    }

    public function show(Carrera $carrera)
    {
        return view('carrera.show', compact('carrera'));
    }

    public function edit(Carrera $carrera)
    {
        return view('carrera.edit', compact('carrera'));
    }

    public function update(CarreraRequest $request, Carrera $carrera)
    {
        $data = $request->validated();
        if ($request->hasFile('imagen')) {
            if ($carrera->imagen && file_exists(public_path($carrera->imagen))) {
                unlink(public_path($carrera->imagen));
            }

            $nombreLimpio = preg_replace('/[^A-Za-z0-9\-]/', '_', $data['nombre']);
            $imagenNombre = $nombreLimpio . '_' . time() . '.' . $request->file('imagen')->getClientOriginalExtension();

            $request->file('imagen')->move(public_path('images'), $imagenNombre);

            $data['imagen'] = 'images/' . $imagenNombre;
        }
        $carrera->update($data);
        return redirect()->route('carreras.index')->with('success', 'Carrera actualizada con éxito.');
    }

    public function activar($id)
    {
        $carrera = Carrera::findOrFail($id);
        $carrera->estado = 1; 
        $carrera->save();
    
        return redirect()->route('carreras.index')->with('success', 'Carrera activada.');
    }
    
    public function desactivar($id)
    {
        $carrera = Carrera::findOrFail($id);
        $carrera->estado = 0; 
        $carrera->save();
    
        return redirect()->route('carreras.index')->with('success', 'Carrera desactivada.');
    }
    
}
