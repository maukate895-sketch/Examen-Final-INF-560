<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('guias.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:255'],
            'idiomas' => ['nullable', 'string', 'max:255'],
        ];
    }
}