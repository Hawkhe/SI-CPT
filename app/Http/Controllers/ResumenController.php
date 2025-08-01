<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yooper\TextSummary\Summarizer;

class ResumenController extends Controller
{
    public function resumirTexto(Request $request)
    {
        $texto = $request->input('texto');

        if (!$texto) {
            return response()->json(['error' => 'Texto no proporcionado'], 400);
        }

        $summarizer = new Summarizer();

        $resumen = $summarizer->summarize($texto, 3);

        return response()->json(['resumen' => $resumen]);
    }
}
