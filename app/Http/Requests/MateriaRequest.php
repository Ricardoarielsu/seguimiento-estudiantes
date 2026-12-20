<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Carrera;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MateriaRequest extends FormRequest
{

    public function authorize(): bool
    {

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $carrera = Carrera::find($this->input('carrera_id'));
        $maxNivel = $carrera?->total_niveles ?? 12;
        return [
         'carrera_id' => ['required', 'integer', 'exists:carreras,id' ],
            
         'codigo' => ['required', 'string', 'max:20', Rule::unique('materias', 'codigo')->ignore($this->route('materia'))],
         'nombre' => ['required' , 'string' , 'max:120'],
        'nivel' => ['required', 'integer', 'min:1', 'max:' . $maxNivel],

        ];
    }

    public function messages(): array
    {
        return [
            'carrera_id.required' => 'El ID de la carrera es obligatorio.',
            'carrera_id.integer' => 'El ID de la carrera debe ser un número entero.',
            'carrera_id.exists' => 'La carrera seleccionada no existe.',
            'codigo.required' => 'El código de la materia es obligatorio.',
            'codigo.string' => 'El código de la materia debe ser una cadena de texto.',
            'codigo.unique' => 'El código de la materia ya está en uso.',
            'codigo.max' => 'El código de la materia no debe exceder los 20 caracteres.',
            'nombre.required' => 'El nombre de la materia es obligatorio.',
            'nombre.string' => 'El nombre de la materia debe ser una cadena de texto.',
            'nombre.max' => 'El nombre de la materia no debe exceder los 120 caracteres.',
            'nivel.required' => 'El nivel de la materia es obligatorio.',
            'nivel.integer' => 'El nivel de la materia debe ser un número entero.',
            'nivel.min' => 'El nivel de la materia debe ser al menos 1.',
            'nivel.max' => "El nivel de la materia no debe exceder el total de niveles de la carrera (:max).",
        ];
    }
}
