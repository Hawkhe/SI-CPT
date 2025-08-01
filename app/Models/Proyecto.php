<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Carrera;
use App\Models\TiposProyecto;
use App\Models\Estudiante;

/**
 * Class Proyecto
 *
 * @property int $id
 * @property string $titulo
 * @property string $descripcion
 * @property string|null $documento
 * @property int $estudiante_id
 * @property int $carrera_id
 * @property int $docente_tutor_id
 * @property \Illuminate\Support\Carbon $fecha_de_publicacion
 * @property int $tipo_proyecto_id
 * @property string|null $resumen
 *
 * @property-read Carrera $carrera
 * @property-read User $docente_tutor
 * @property-read TiposProyecto $tipoProyecto
 * @property-read Estudiante $estudiante
 */
class Proyecto extends Model
{
    public $timestamps = false;

    protected $dates = ['fecha_de_publicacion'];

    protected $perPage = 20;

    protected $fillable = [
        'titulo',
        'descripcion',
        'documento',
        'estudiante_id',
        'carrera_id',
        'docente_tutor_id',
        'fecha_de_publicacion',
        'tipo_proyecto_id',
        'resumen',
    ];

    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'carrera_id');
    }

    public function docente_tutor()
    {
        return $this->belongsTo(User::class, 'docente_tutor_id');
    }

    public function tipoProyecto()
    {
        return $this->belongsTo(TiposProyecto::class, 'tipo_proyecto_id');
    }

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

}
