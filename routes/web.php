<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\DocenteCarreraController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\TiposProyectoController;
use App\Http\Controllers\EstudianteController;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;


use Illuminate\Support\Facades\Auth;  // Para resolver Auth::routes()
use Illuminate\Support\Facades\File; // Para resolver File::exists()
// Rutas de autenticación

Auth::routes();
/*
|--------------------------------------------------------------------------
| Rutas públicas (sin autenticación)
|--------------------------------------------------------------------------
*/

Route::get('/', [WelcomeController::class, 'index'])->name('welcome.index');

// Rutas para probar la API de resumen de texto (IA)
// Rutas de importación de estudiantes
Route::get('/estudiantes/importar', [EstudianteController::class, 'importForm'])->name('estudiantes.import.form');
Route::post('/estudiantes/importar', [EstudianteController::class, 'import'])->name('estudiantes.import');

Route::get('/probar-gemini-flash', function () {
    $apiKey = env('GEMINI_API_KEY');

    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
    ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
        'contents' => [
            [
                'parts' => [
                    ['text' => 'Resume este texto: El presente proyecto busca desarrollar una app móvil para gestionar inventarios en microempresas.']
                ]
            ]
        ]
    ]);

    if ($response->successful()) {
        return $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? 'Sin respuesta';
    }

    return response()->json([
        'status' => $response->status(),
        'error' => $response->body(),
    ], $response->status());
});


/*
|--------------------------------------------------------------------------
| Rutas protegidas por el middleware `auth`
|--------------------------------------------------------------------------
*/
Route::get('/', [WelcomeController::class, 'index'])->name('welcome.index');

// Autenticación (estas rutas están protegidas automáticamente por Laravel)


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    /* Rutas para gestión de Carreras */
    Route::resource('carreras', CarreraController::class); // CRUD para carreras
    Route::post('carreras/{id}/activar', [CarreraController::class, 'activar'])->name('carreras.activar');
    Route::post('carreras/{id}/desactivar', [CarreraController::class, 'desactivar'])->name('carreras.desactivar');

    /* Rutas para gestión de Docentes */
    Route::resource('docente-carreras', App\Http\Controllers\DocenteCarreraController::class);

    Route::post('docentes/{id}/activar', [DocenteCarreraController::class, 'activar'])->name('docentes.activar');
    Route::post('docentes/{id}/desactivar', [DocenteCarreraController::class, 'desactivar'])->name('docentes.desactivar');

    /* Rutas para gestión de usuarios */
    Route::resource('users', App\Http\Controllers\UserController::class);

    /* Rutas para gestión de Proyectos */
    Route::resource('proyectos', ProyectoController::class);
    Route::get('/proyecto/carrera/{id}', [ProyectoController::class, 'filtrarPorCarrera'])->name('proyectos.filtrar');

    /* Rutas para gestión de reportes */
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/pdf', [ReporteController::class, 'generarPDF'])->name('reportes.pdf');

    /* Tipos de proyectos */
    Route::resource('tipos-proyecto', TiposProyectoController::class);
    Route::post('tipos-proyecto/{id}/activar', [TiposProyectoController::class, 'activar'])->name('tipos-proyecto.activar');
    Route::post('tipos-proyecto/{id}/desactivar', [TiposProyectoController::class, 'desactivar'])->name('tipos-proyecto.desactivar');

    /* Rutas adicionales para Proyectos */
    Route::get('/proyecto/resumir/{proyecto}', [ProyectoController::class, 'resumirProyecto'])->name('proyecto.resumir');
    Route::post('/proyecto/guardar', [ProyectoController::class, 'guardarProyecto'])->name('proyecto.guardar');

    /* Rutas para gestión de Estudiantes */
    Route::resource('estudiantes', EstudianteController::class);
Route::get('/estudiantes/search', [ProyectoController::class, 'searchEstudiantes'])->name('estudiantes.search');

});

// En rutas web:
Route::get('/documentos/{filename}', function ($filename) {
    $path = storage_path('app/' . $filename);

    if (!File::exists($path)) {
        abort(404);
    }

    return response()->file($path);
});

Route::get('/proyecto/ver/{id}', [WelcomeController::class, 'verProyecto'])->name('proyecto.ver');
