<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessageReceived extends Mailable
{
    public function __construct(public Contact $contact)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            // Hitting "Reply" in Gmail answers the visitor directly
            replyTo: [new Address($this->contact->email, $this->contact->name)],
            subject: 'New contact message from ' . $this->contact->name
                . ' (' . $this->contact->interested_in . ')',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-message');
    }
}
