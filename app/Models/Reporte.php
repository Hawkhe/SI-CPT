<?php
// app/Models/Reporte.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Reporte extends Model
{
    protected $table = 'proyectos';

    public static function proyectosMasVistos()
    {
        return self::orderBy('contador_vistas', 'desc')->take(10)->get();
    }
    public function tipoProyecto()
    {
        return $this->belongsTo(TiposProyecto::class);
    }
    public function carrera()
    {
        return $this->belongsTo(Carrera::class);
    }

    public static function proyectosPorAno()
    {
        return self::select(DB::raw('YEAR(fecha_de_publicacion) as year'), DB::raw('SUM(contador_vistas) as total'))
                    ->groupBy('year')
                    ->orderByDesc('total')
                    ->get();
    }

    public static function proyectosPorCarrera()
{
    return DB::table('proyectos')
        ->join('carreras', 'proyectos.carrera_id', '=', 'carreras.id')
        ->select('carreras.nombre', DB::raw('COUNT(*) as total'))
        ->groupBy('carreras.nombre')
        ->get();
}

   

    public static function proyectosPublicadosPorCarrera()
{
    return DB::table('proyectos')
        ->join('carreras', 'proyectos.carrera_id', '=', 'carreras.id')
        ->whereNotNull('proyectos.fecha_de_publicacion')
        ->select('carreras.nombre', DB::raw('COUNT(*) as total'))
        ->groupBy('carreras.nombre')
        ->get();
}


    
   public static function proyectosPorTipo()
{
    return DB::table('proyectos')
        ->join('tipos_proyecto', 'proyectos.tipo_proyecto_id', '=', 'tipos_proyecto.id')
        ->select('tipos_proyecto.nombre', DB::raw('COUNT(*) as total'))
        ->groupBy('tipos_proyecto.nombre')
        ->get();
}

}
?>