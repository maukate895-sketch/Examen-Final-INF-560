<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGuiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $guia = $this->route('guia');

        return $guia && $this->user()?->can('update', $guia);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'telefono' => ['sometimes', 'nullable', 'string', 'max:255'],
            'idiomas' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }
}