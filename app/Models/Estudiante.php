<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Estudiante
 *
 * @property $id
 * @property $primer_apellido
 * @property $segundo_apellido
 * @property $nombre
 * @property $anio_egreso
 * @property $carrera_id
 * @property $created_at
 * @property $updated_at
 *
 * @property Carrera $carrera
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Estudiante extends Model
{
    

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['primer_apellido', 'segundo_apellido', 'nombre', 'anio_egreso', 'carrera_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function carrera()
    {
        return $this->belongsTo(\App\Models\Carrera::class, 'carrera_id', 'id');
    }
        public function docentes()
    {
        return $this->belongsToMany(User::class, 'docente_carreras', 'carrera_id', 'docente_id');
    }

    
}
