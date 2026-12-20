<?php

namespace App\Http\Requests;

use App\Models\Carrera;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EstudianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $carrera = Carrera::find($this->input('carrera_id'));
        $maxNivel = $carrera?->total_niveles ?? 12;

        return [
            'carrera_id' => ['required', 'integer', 'exists:carreras,id'],
            'email'      => ['nullable', 'email', 'max:120'],
            'identificacion' => ['required', 'string', 'max:20', Rule::unique('estudiantes', 'identificacion')->ignore($this->route('estudiante'))],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'nivel' => ['required', 'integer', 'min:1', 'max:' . $maxNivel],
        ];
    }

    public function messages(): array
    {
        return [
            'carrera_id.required' => 'El ID de la carrera es obligatorio.',
            'carrera_id.integer' => 'El ID de la carrera debe ser un número entero.',
            'carrera_id.exists' => 'La carrera seleccionada no existe.',
            'email.email' => 'El correo electrónico debe ser una dirección de correo válida.',
            'email.max' => 'El correo electrónico no debe exceder los 120 caracteres.',
            'identificacion.required' => 'La identificación del estudiante es obligatoria.',
            'identificacion.string' => 'La identificación del estudiante debe ser una cadena de texto.',
            'identificacion.unique' => 'La identificación del estudiante ya está en uso.',
            'identificacion.max' => 'La identificación del estudiante no debe exceder los 20 caracteres.',
            'nombres.required' => 'Los nombres del estudiante son obligatorios.',
            'nombres.string' => 'Los nombres del estudiante deben ser una cadena de texto.',
            'nombres.max' => 'Los nombres del estudiante no deben exceder los 100 caracteres.',
            'apellidos.required' => 'Los apellidos del estudiante son obligatorios.',
            'apellidos.string' => 'Los apellidos del estudiante deben ser una cadena de texto.',
            'apellidos.max' => 'Los apellidos del estudiante no deben exceder los 100 caracteres.',
            'nivel.required' => 'El nivel del estudiante es obligatorio.',
            'nivel.integer' => 'El nivel del estudiante debe ser un número entero.',
            'nivel.min' => "El nivel del estudiante debe ser al menos 1.",
            'nivel.max' => "El nivel del estudiante no debe exceder el total de niveles de la carrera (:max).",
        ];
    }
}