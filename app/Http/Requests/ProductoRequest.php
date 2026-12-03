<?php

namespace App\Http\Requests;

use App\Models\Producto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductoRequest extends FormRequest
{
    /** La autorización se hace con Policies en el controlador; aquí solo validamos datos. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $esAlta = $this->isMethod('POST');

        return [
            'nombre' => ['required', 'string', 'min:3', 'max:120', "regex:/^[\pL\pN\s.,#\-]+$/u"],
            'descripcion' => ['required', 'string', 'min:10', 'max:1000'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:10000'],
            'categorias' => ['required', 'array', 'min:1', 'max:5'],
            'categorias.*' => ['integer', 'distinct', Rule::exists('categorias', 'id')],
            'imagenes' => [Rule::requiredIf($esAlta), 'array', 'max:6'],
            'imagenes.*' => [
                'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048',
                'dimensions:min_width=200,min_height=200,max_width=4000,max_height=4000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos :min caracteres.',
            'nombre.regex' => 'El nombre contiene caracteres no permitidos.',
            'descripcion.min' => 'La descripción debe tener al menos :min caracteres.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.decimal' => 'El precio admite máximo 2 decimales.',
            'precio.min' => 'El precio mínimo es $:min.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',
            'categorias.required' => 'Selecciona al menos una categoría.',
            'categorias.*.exists' => 'Una de las categorías seleccionadas no existe.',
            'imagenes.required' => 'Sube al menos una imagen del producto.',
            'imagenes.max' => 'Puedes subir máximo :max imágenes.',
            'imagenes.*.image' => 'Cada archivo debe ser una imagen.',
            'imagenes.*.mimes' => 'Las imágenes deben ser JPG, PNG o WEBP.',
            'imagenes.*.max' => 'Cada imagen debe pesar máximo 2 MB.',
            'imagenes.*.dimensions' => 'Cada imagen debe medir entre 200x200 y 4000x4000 píxeles.',
        ];
    }
}
