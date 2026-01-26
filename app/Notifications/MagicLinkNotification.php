<?php

namespace App\Notifications;

use App\Models\MagicLoginToken;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MagicLinkNotification extends Notification
{
    use Queueable;

    public function __construct(
        public MagicLoginToken $token
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('magic-link.verify', ['token' => $this->token->token]);

        return (new MailMessage)
            ->subject('Your Login Link')
            ->line('Click the button below to log in to your account.')
            ->action('Log In', $url)
            ->line('This link will expire in 15 minutes.')
            ->line('If you did not request this login link, please ignore this email.');
    }
}
