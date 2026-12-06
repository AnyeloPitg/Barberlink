<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CodigoAccesoMail extends Mailable
{
    use SerializesModels;

    public $codigo;
    public $nombre;

    public function __construct(string $codigo, string $nombre)
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'BARBERLINK | Tu código de acceso');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.codigo-acceso');
    }
}