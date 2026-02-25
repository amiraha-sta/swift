<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class emailTemplate extends Mailable
{
    use Queueable, SerializesModels;

    public $details;
    public $subject;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details,$subject)
    {
        $this->details = $details;
	    $this->subject = $subject;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $message = $this->from($this->details['fromAddress'], $this->details['fromName'])
                        ->subject($this->subject)
                        ->view('email.emailTemplate',["details" => $this->details, "message" => $this]);
        
        $this->withSwiftMessage(function ($message) {
            $message->attachments = "empty"; 
        });

        return $message;
    }
}
