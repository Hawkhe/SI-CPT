<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Class Carrera
 *
 * @property int $id
 * @property string $nombre
 * @property string|null $imagen
 * @property int $estado
 * @property Proyecto[] $proyectos
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Carrera extends Model
{
    public $timestamps = false;

    protected $table = 'carreras';

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['nombre', 'imagen', 'estado']; // Agregamos 'estado' aquí.

    /**
     * Relación con la tabla proyectos.
     */
    public function proyectos()
    {
        return $this->hasMany(\App\Models\Proyecto::class, 'carrera_id', 'id');
    }
    
        public function docentes()
    {
        return $this->belongsToMany(User::class, 'docente_carreras', 'carrera_id', 'docente_id');
    }


    /**
     * Devuelve la URL pública de la imagen.
     */
    public function getImagenUrlAttribute()
    {
        return $this->imagen ? Storage::url($this->imagen) : asset('images/default.png');
    }

    /**
     * Activa la carrera (estado = 1).
     */
    public function activar()
    {
        $this->estado = 1;
        $this->save();
    }

    /**
     * Desactiva la carrera (estado = 0).
     */
    public function desactivar()
    {
        $this->estado = 0;
        $this->save();
    }
}
