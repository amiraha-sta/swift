<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Mail;
use App\Mail\emailTemplateError;

class emailDispatchError implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public $Email;
    public $Body;
    public $Emailtitle;
    public $subject;
    public $logo;


    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($Email,$title,$subject,$body,$logo)
    {
        $this->Email = $Email;
        $this->Emailtitle = $title;
        $this->Body = $body;
        $this->subject = $subject;
        $this->logo = $logo;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $details = [
            'title' => $this->Emailtitle,
            'body' => $this->Body,
            'logo' => $this->logo,
       ];
        $email = trim($this->Email);
        Mail::to($email)->send(new emailTemplateError($details,$this->subject));
    }
}
