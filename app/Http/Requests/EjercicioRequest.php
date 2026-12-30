<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EjercicioRequest extends FormRequest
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
            'lenguaje' => 'nullable|string|max:150', 
            'descripcion' => 'required|string|max:2000',
            'pseudocodigo' => 'required|string|max:2000',
            'solucion' => 'required|string|max:2000',
            'respuesta' => 'nullable|string|max:150',
            'imagen' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'], // Máximo 2MB  
            'remove_imagen' => ['nullable', 'boolean'],    
        ];

    }
}
