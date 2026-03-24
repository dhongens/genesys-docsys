<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Reset your Genesys Docsys password')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('A password reset was requested for your Genesys Docsys account.')
            ->line('Use the secure link below to choose a new password.')
            ->action('Reset Password', $resetUrl)
            ->line('If you did not request this change, no action is required.')
            ->salutation('Genesys Docsys Security');
    }
}
