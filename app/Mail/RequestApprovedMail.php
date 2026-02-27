<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RequestApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $projectName,
        public ?string $projectCode,
        public ?string $orgName,
        public string $statusText,
        public string $messageText
    ) {}

    public function build()
    {
        return $this->subject("ZiPS - Implementation Request {$this->statusText}")
            ->markdown('emails.request-approved');
    }
}
