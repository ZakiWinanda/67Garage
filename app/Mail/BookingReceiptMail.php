<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking)
    {
    }

    public function envelope(): Envelope
    {
        $receiptNo = $this->booking->receipt_number ?: $this->booking->booking_code;
        return new Envelope(
            subject: "Struk Servis Resmi 67 Garage — #{$receiptNo}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_receipt',
        );
    }
}

