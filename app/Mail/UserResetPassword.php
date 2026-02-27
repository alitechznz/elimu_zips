<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class UserResetPassword extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $token;
    public string $temporaryPassword;

    public function __construct(User $user, string $temporaryPassword, string $token)
    {
        $this->user = $user;
        $this->temporaryPassword = $temporaryPassword;
        $this->token = $token;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Password Notification'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.user-reset-password',
            with: [
                'user' => $this->user,
                'temporaryPassword' => $this->temporaryPassword,
                'expiresAt' => $this->user->password_expires_at,
                'token' => $this->token,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
