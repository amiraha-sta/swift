<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Mail;
use App\Mail\emailTemplateSwift;

class emailDispatchSwift implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $Email;
    public $Emailtitle;
    public $body;
    public $subject;
    protected $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($Email,$title,$body,$subject,$attachmentList=[])
    {
        $this->Email = $Email;
        $this->Emailtitle = $title;
        $this->body = $body;
        $this->subject = $subject;
        $this->data = $attachmentList;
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
            'body' => $this->body,
        ];
        $email = trim($this->Email);
        Mail::to(strval($email))->send(new emailTemplateSwift($details,$this->subject,$this->data));
    }
}
