<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConceptNoteNotification extends Notification
{
    use Queueable;

    protected $body, $title, $url, $sender;

    public function __construct($body, $title, $url, $sender)
    {
        $this->body = $body;
        $this->title = $title;
        $this->url = 'v1/' . ltrim($url, '/');
        $this->sender = $sender;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title)
            ->view('mail.concept_note_notification', [
                'name'   => $notifiable->name,
                'title'  => $this->title,
                'body'   => $this->body,     // ✅ changed
                'url'    => url($this->url),
                'sender' => $this->sender,
            ]);
    }

    public function toDatabase($notifiable)
    {
        return [
            'title'  => $this->title,
            'body'   => $this->body,      // ✅ changed
            'sender' => $this->sender,
            'url'    => $this->url,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'  => $this->title,
            'body'   => $this->body,
            'sender' => $this->sender,
            'url'    => $this->url,
        ];
    }
}
