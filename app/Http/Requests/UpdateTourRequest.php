<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('tour'));
    }

    public function rules(): array
    {
        return [
            'categoria_id' => ['sometimes', 'exists:categorias,id'],
            'guia_id' => ['sometimes', 'exists:guias,id'],
            'nombre' => ['sometimes', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'precio' => ['sometimes', 'numeric', 'min:0'],
            'duracion_horas' => ['sometimes', 'integer', 'between:1,72'],
            'cupos' => ['sometimes', 'integer', 'min:1'],
            'fecha' => ['sometimes', 'date', 'after:today'],
        ];
    }
}