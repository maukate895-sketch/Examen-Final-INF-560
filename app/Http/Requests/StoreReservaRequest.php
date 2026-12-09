<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'personas' => ['required', 'integer', 'min:1'],
            'servicios' => ['sometimes', 'array'],
            'servicios.*.id' => ['required', 'exists:servicios,id'],
            'servicios.*.cantidad' => ['required', 'integer', 'min:1'],
        ];
    }
}
