<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PublicacionsCompartides extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Collection $publicacions)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nuevas publicaciones científicas',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.publicacions-compartides',
        );
    }
}
