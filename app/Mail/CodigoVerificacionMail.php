<?php

namespace App\Mail;

use App\Models\Codigo2fa;
use App\Models\Usuario;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CodigoVerificacionMail extends Mailable
{
    public function __construct(public Usuario $usuario, public Codigo2fa $codigo)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Tu código de verificación');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.codigo');
    }
}
