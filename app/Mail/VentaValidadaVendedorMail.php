<?php

namespace App\Mail;

use App\Models\Venta;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Se envía al VENDEDOR cuando un gerente valida la venta.
 * Personalización: asunto con el nombre del producto y vista con
 * producto, cantidad, total y datos del comprador (propiedades públicas).
 */
class VentaValidadaVendedorMail extends Mailable
{
    public function __construct(public Venta $venta)
    {
        $this->venta->loadMissing('producto.vendedor', 'comprador');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Vendiste: {$this->venta->producto->nombre}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.venta-vendedor');
    }
}
