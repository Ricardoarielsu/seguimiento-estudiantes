<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estudiante_id' => ['required', 'integer', 'exists:estudiantes,id'],
            'nota' => ['required', 'numeric', 'min:0', 'max:10'],
            'materia_id' => ['required', 'integer', 'exists:materias,id', Rule::unique('calificaciones', 'materia_id')
                ->where('estudiante_id', $this->input('estudiante_id'))
                ->ignore($this->route('calificacion'))],
        ];

    }

    public function messages(): array
    {
        return [
            'estudiante_id.required' => 'El ID del estudiante es obligatorio.',
            'estudiante_id.integer' => 'El ID del estudiante debe ser un número entero.',
            'estudiante_id.exists' => 'El estudiante seleccionado no existe.',
            'nota.required' => 'La nota es obligatoria.',
            'nota.numeric' => 'La nota debe ser un número.',
            'nota.min' => 'La nota no puede ser menor que 0.',
            'nota.max' => 'La nota no puede ser mayor que 10.',
            'materia_id.required' => 'El ID de la materia es obligatorio.',
            'materia_id.integer' => 'El ID de la materia debe ser un número entero.',
            'materia_id.exists' => 'La materia seleccionada no existe.',
            'materia_id.unique' => 'El estudiante ya tiene una calificación registrada para esta materia.',
        ];
    }
}
