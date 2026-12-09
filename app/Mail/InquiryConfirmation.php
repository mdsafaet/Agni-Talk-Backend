<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $customerName,
        public string $reference,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [
                new Address(
                    'customer.care@agni.com',
                    'AgniTalk Customer Care'
                ),
            ],
            subject: 'We have received your enquiry — AgniTalk',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiries.confirmation',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}