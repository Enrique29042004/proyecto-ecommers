<?php

namespace App\Mail;

use App\Models\Venta;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Se envía al COMPRADOR: incluye el correo del vendedor y la instrucción de contacto. */
class VentaValidadaCompradorMail extends Mailable
{
    public function __construct(public Venta $venta)
    {
        $this->venta->loadMissing('producto.vendedor', 'comprador');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Tu compra fue validada');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.venta-comprador');
    }
}
