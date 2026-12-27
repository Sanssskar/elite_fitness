<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PaymentStatusMail extends Mailable
{
    public function __construct(public Payment $payment)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Your payment was {$this->payment->status} | Elite Fitness Studio");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment-status');
    }
}
