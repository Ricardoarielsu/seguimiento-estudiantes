<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarreraRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100', Rule::unique('carreras', 'nombre')->ignore($this->route('carrera'))],
            'total_niveles' => ['required', 'integer', 'min:1', 'max:12'],

        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la carrera es obligatorio.',
            'nombre.string' => 'El nombre de la carrera debe ser una cadena de texto.',
            'nombre.max' => 'El nombre de la carrera no debe exceder los 100 caracteres.',
            'nombre.unique' => 'El nombre de la carrera ya está en uso.',
            'total_niveles.required' => 'El total de niveles es obligatorio.',
            'total_niveles.integer' => 'El total de niveles debe ser un número entero.',
            'total_niveles.min' => 'El total de niveles debe ser al menos 1.',
            'total_niveles.max' => 'El total de niveles no debe exceder los 12.',
        ];
    }
}
