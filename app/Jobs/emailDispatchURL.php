<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Illuminate\Support\Facades\Storage;
use Throwable;
use Mail;
use App\Mail\emailTemplateURL;

class emailDispatchURL implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $Email;
    public $Emailtitle;
    public $header;
    public $subject;
    public $body;
    public $contact;
    public $logo;
    public $link;
    public $fromAddress;
    public $fromName;
    

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($Email,$title,$subject,$header,$body,$contact,$logo, $link, $fromAddress, $fromName)
    {
        $this->Email = $Email;
        $this->Emailtitle = $title;
        $this->subject = $subject;
        $this->header = $header;
        $this->body = $body;
        $this->contact = $contact;
        $this->logo = $logo;
        $this->link = $link;
        $this->fromAddress  = $fromAddress;
        $this->fromName = $fromName;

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
            'header' => $this->header,
            'body' => $this->body,
            'contact' => $this->contact,
            'logo' => $this->logo,
            'link' => $this->link,
            'fromAddress' => $this->fromAddress,
            'fromName' => $this->fromName,

       ];
        $email = trim($this->Email);
        Mail::to($email)->send(new emailTemplateURL($details,$this->subject));
    }
}
