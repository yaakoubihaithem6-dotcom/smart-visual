<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CheckoutMagicLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public $url;
    public $orderNumber;

    public function __construct($url, $orderNumber = null)
    {
        $this->url = $url;
        $this->orderNumber = $orderNumber;
    }

    public function build()
    {
        return $this->subject('Validation Email')
            ->view('emails.checkout');
    }
}