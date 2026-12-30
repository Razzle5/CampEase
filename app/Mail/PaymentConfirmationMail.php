<?php

namespace App\Mail;

use App\Models\EquipmentRental;
use App\Models\SpotBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SpotBooking $spotBooking,
        public ?EquipmentRental $linkedRental,
        public string $qrPngUrl,
        public string $detailUrl,
        public string $paymentMethodLabel,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pembayaran Berhasil & QR Check-In '.$this->spotBooking->booking_code.' - CampEase',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-confirmation',
        );
    }
}
