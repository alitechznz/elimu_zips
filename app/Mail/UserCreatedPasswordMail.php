<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserCreatedPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user, $token;

    public function __construct($user, $token)
    {
        $this->user = $user;
        $this->token = $token;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Set Up Your Password (ZiPS)'
        );
    }
    public function content(): Content
    {
        return new Content(
            view: 'mail.send-password-link',
            with: [
                'user' => $this->user,
                'token' => $this->token,
            ]
        );
    }
}

