<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactResponseMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contactName;
    public $responseMessage;

    public function __construct($contactName, $responseMessage)
    {
        $this->contactName = $contactName;
        $this->responseMessage = $responseMessage;
    }

    public function build()
    {
        return $this->subject('Response to your contact message')
            ->view('emails.contact-response');
    }
}
