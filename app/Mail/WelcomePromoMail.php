<?php

namespace App\Mail;

use App\Models\PromoCode;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomePromoMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly PromoCode $promoCode
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Ваша скидка 15% на любимый кофе!',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.welcome-promo',
        );
    }
}
