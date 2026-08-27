<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    // Estas variables quedan disponibles en la vista del correo
    public $url;
    public $nombre;

    public function __construct(string $url, string $nombre)
    {
        $this->url = $url;
        $this->nombre = $nombre;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'BARBERLINK | Recupera tu contraseña',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset-password',   // ← la vista del correo
        );
    }
}