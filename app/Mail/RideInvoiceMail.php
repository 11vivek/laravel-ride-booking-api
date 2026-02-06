<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class RideInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;
    

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $ride;
    public function __construct($ride)
    {
         $this->ride = $ride;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $pdf = Pdf::loadView('invoice', ['ride' => $this->ride]);

        return $this->subject('Your Ride Invoice')
            ->view('emails.invoice')
            ->attachData($pdf->output(), 'invoice.pdf');
    }
}
