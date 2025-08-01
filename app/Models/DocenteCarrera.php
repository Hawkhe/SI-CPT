<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DocenteCarrera
 *
 * @property $user_id
 * @property $carrera_id
 *
 * @property User $user
 * @property Carrera $carrera
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DocenteCarrera extends Model
{
    

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
   
        protected $fillable = ['docente_id', 'carrera_id'];
    
        // Relación con el modelo User
        public function user()
        {
            return $this->belongsTo(\App\Models\User::class, 'docente_id', 'id');
        }
    
        // Relación con el modelo Carrera
        public function carrera()
        {
            return $this->belongsTo(\App\Models\Carrera::class, 'carrera_id', 'id');
        }
    
    

   

}
