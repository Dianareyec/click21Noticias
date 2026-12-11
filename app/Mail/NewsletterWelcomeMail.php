<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class NewsletterWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $unsubscribeUrl;

    public function __construct(public NewsletterSubscriber $subscriber)
    {
        $this->unsubscribeUrl = URL::signedRoute('newsletter.unsubscribe', [
            'subscriber' => $subscriber->id,
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '¡Bienvenido al boletín de Click 21 Noticias!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter-welcome',
        );
    }
}
