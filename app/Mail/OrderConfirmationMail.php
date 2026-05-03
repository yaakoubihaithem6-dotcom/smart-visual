<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $cartItems;
    public float $total;
    public array $customer;

    public function __construct(array $cartItems, float $total, array $customer = [])
    {
        $this->cartItems = $cartItems;
        $this->total = $total;
        $this->customer = $customer;
    }

    public function build()
    {
        return $this->subject('Confirmation de commande')
            ->view('emails.order_confirmation');
    }
}

