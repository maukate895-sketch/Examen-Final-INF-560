<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubirImagenRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('tour'));
    }
    public function rules(): array
    {
        return ['imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']];
    }
}
