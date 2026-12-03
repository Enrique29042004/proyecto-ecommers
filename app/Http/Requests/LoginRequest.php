<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9_.-]+$/'],
            'password' => ['required', 'string', 'min:4', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Escribe tu nombre de usuario.',
            'username.min' => 'El usuario debe tener al menos :min caracteres.',
            'username.regex' => 'El usuario solo puede contener letras, números, punto, guion y guion bajo.',
            'password.required' => 'Escribe tu contraseña.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
        ];
    }
}
