<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            'name' => 'required|string|max:100',
            'asunto' => 'required|string|max:100',
            'email' => 'nullable|string|email|max:100', 
            'message' => 'nullable|string|max:1000',
        ];
    }

    // Funcion mensajes de error

    public function messages(): array
    {
        return[
            'name.required' => 'El nombre es requerido',
            'asunto.required' => 'Asunto del mensaje es requerido',
            'email.required' => 'Se requiere ingresar un correo',
            'email.email'=> 'Debe ser un formato de correo valido',
            'message.required' => 'Ingresa un mensaje',
        ];
    }
}
