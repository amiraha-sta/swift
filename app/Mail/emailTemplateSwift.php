<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class emailTemplateSwift extends Mailable
{
    use Queueable, SerializesModels;

    public $details;
    public $subject;
    protected $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details,$subject, $data=[])
    {
        $this->details = $details;
        $this->subject = $subject;
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        $message = $this->subject($this->subject)->view('email.emailTemplateSwift')->with('details',$this->details)->with(['message' => $this]);
        if(!empty($this->data)){

            $this->withSwiftMessage(function ($message) {
                $message->attachments = $this->data; 
            });
            
            foreach($this->data as &$datas){
                $message->attach($datas);
                
            }

            
            return $message;
        }else{
            $this->withSwiftMessage(function ($message) {
                $message->attachments = "empty"; 
            });
            return $message;
        }

    }
}
