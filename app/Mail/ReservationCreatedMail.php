<?php

namespace App\Mail;

use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Reservation $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
    {
        $pdf = Pdf::loadView('pdf.reservation', [
            'reservation' => $this->reservation,
        ]);

        return $this->subject('Reservation Request Received')
            ->view('emails.reservations.created')
            ->with([
                'reservation' => $this->reservation,
            ])
            ->attachData(
                $pdf->output(),
                'reservation-'.$this->reservation->id.'.pdf',
                [
                    'mime' => 'application/pdf',
                ]
            );
    }
}
