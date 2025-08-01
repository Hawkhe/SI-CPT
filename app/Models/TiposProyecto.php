<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposProyecto
 *
 * @property int $id
 * @property string $nombre
 * @property string|null $descripcion
 * @property string|null $requisitos
 * @property string|null $estructura_documento
 * @property int $estado_tipo_proyecto
 * @property Proyecto[] $proyectos
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TiposProyecto extends Model
{
    public $timestamps = false;
    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $table = 'tipos_proyecto';

    protected $fillable = ['nombre', 'descripcion', 'requisitos', 'estructura_documento', 'estado_tipo_proyecto']; // Añadimos 'estado_tipo_proyecto'

    /**
     * Relación con la tabla proyectos.
     */
    public function proyectos()
    {
        return $this->hasMany(\App\Models\Proyecto::class, 'tipo_proyecto_id', 'id');
    }
    public function activar()
    {
        $this->estado_tipo_proyecto = 1;
        $this->save();
    }
    public function desactivar()
    {
        $this->estado_tipo_proyecto = 0;
        $this->save();
    }
}
