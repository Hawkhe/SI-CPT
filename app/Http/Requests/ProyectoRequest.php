<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProyectoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => 'required|string',
            'descripcion' => 'nullable|string',
            'documento' => 'required|file|mimes:pdf|max:10240', // 10MB máximo
            'estudiante_id' => 'required|exists:estudiantes,id',
            'carrera_id' => 'required|exists:carreras,id',
            'docente_tutor_id' => 'required|exists:users,id',
            'tipo_proyecto_id' => 'required|exists:tipos_proyecto,id',
        ];
    }
    
}
