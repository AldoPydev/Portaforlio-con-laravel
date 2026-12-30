<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EstudioRequest extends FormRequest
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
            'plataforma' => 'nullable|string|max:150', 
            'proyectos' => 'nullable|string|max:150',
            'repositorio' => 'nullable|url:http,https|max:255',
            'fecha' => 'nullable|date',
            'descripcion' => 'required|string|max:2000',
            'imagen' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'], // Máximo 2MB      
        ];

    }
}
