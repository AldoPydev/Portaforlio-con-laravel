<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProyectoRequest extends FormRequest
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
            'titulo' => 'required|string|max:150',
            'fecha' => 'nullable|date',
            'lenguaje' => 'nullable|string|max:150',
            'repositorio' => 'nullable|url:http,https|max:255',
            'justifica' => 'nullable|string|max:2000',
            'descripcion' => 'required|string|max:2000',
            'imagen'        => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'remove_imagen' => ['nullable', 'boolean'],
            'gallery'   => ['nullable', 'array', 'max:10'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
 

        ];
    }
}
