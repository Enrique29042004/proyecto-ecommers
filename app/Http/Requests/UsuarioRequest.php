<?php

namespace App\Http\Requests;

use App\Models\Usuario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuario = $this->route('usuario');
        $esAlta = $this->isMethod('POST');

        return [
            'name' => ['required', 'string', 'min:3', 'max:100', "regex:/^[\pL\s.'-]+$/u"],
            'username' => [
                'required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9_.-]+$/',
                Rule::unique('usuarios', 'username')->ignore($usuario?->id),
            ],
            'email' => [
                'required', 'email:rfc', 'max:255',
                Rule::unique('usuarios', 'email')->ignore($usuario?->id),
            ],
            'password' => [
                $esAlta ? 'required' : 'nullable',
                Password::min(8)->mixedCase()->numbers(),
            ],
            'role' => ['required', Rule::in([Usuario::ADMINISTRADOR, Usuario::GERENTE, Usuario::CLIENTE])],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'El nombre solo puede contener letras, espacios, punto, apóstrofo y guion.',
            'username.unique' => 'Ese nombre de usuario ya está en uso.',
            'username.regex' => 'El usuario solo admite letras, números, punto, guion y guion bajo.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'email.unique' => 'Ese correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
            'password.mixed' => 'La contraseña debe incluir mayúsculas y minúsculas.',
            'password.numbers' => 'La contraseña debe incluir al menos un número.',
            'role.in' => 'El rol seleccionado no es válido.',
        ];
    }
}
