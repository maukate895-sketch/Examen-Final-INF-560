<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;
use App\Models\Tour;
class StoreTourRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Tour::class);
    }
    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'exists:categorias,id'],
            'guia_id' => ['required', 'exists:guias,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'precio' => ['required', 'numeric', 'min:0'],
            'duracion_horas' => ['required', 'integer', 'between:1,72'],
            'cupos' => ['required', 'integer', 'min:1'],
            'fecha' => ['required', 'date', 'after:today'],
        ];
    }
}
