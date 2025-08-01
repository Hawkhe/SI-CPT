<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function index()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'No tienes permisos para acceder a esta página.');
        }
        return view('reportes.index', [
            'porTipo' => Reporte::proyectosPorTipo(),
            'masVistos' => Reporte::proyectosMasVistos(),
            'porAno' => Reporte::proyectosPorAno(),
            'porCarrera' => Reporte::proyectosPorCarrera(),
            'publicadosPorCarrera' => Reporte::proyectosPublicadosPorCarrera()
        ]);
    }

    public function generarPDF()
    {
        $data = [
            'masVistos' => Reporte::proyectosMasVistos(),
            'porAno' => Reporte::proyectosPorAno(),
            'porCarrera' => Reporte::proyectosPorCarrera(),
            'publicadosPorCarrera' => Reporte::proyectosPublicadosPorCarrera(),
        ];

        $pdf = Pdf::loadView('reportes.pdf', $data);

        return $pdf->download('reportes.pdf');
    }
}
