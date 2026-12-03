<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class VentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $producto = $this->route('producto');

        return [
            'cantidad' => [
                'required', 'integer', 'min:1', 'max:20',
                // La cantidad no puede superar el stock disponible
                function (string $attribute, mixed $value, Closure $fail) use ($producto) {
                    if ((int) $value > $producto->stock) {
                        $fail("Solo hay {$producto->stock} unidades disponibles.");
                    }
                },
            ],
            'ticket' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'cantidad.required' => 'Indica la cantidad a comprar.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'Debes comprar al menos :min unidad.',
            'cantidad.max' => 'Máximo :max unidades por compra.',
            'ticket.required' => 'Debes adjuntar el comprobante (ticket) de pago.',
            'ticket.mimes' => 'El comprobante debe ser JPG, PNG o PDF.',
            'ticket.max' => 'El comprobante debe pesar máximo 4 MB.',
        ];
    }
}
