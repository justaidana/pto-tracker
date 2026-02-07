<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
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
        $url = route('invitation.accept', ['token' => $notifiable->invitation_token]);

        return (new MailMessage)
            ->subject('You have been invited to the PTO Tracker')
            ->greeting("Hello {$notifiable->name}!")
            ->line('You have been invited to join the PTO Tracker system.')
            ->line("You have been assigned the role of **{$notifiable->role}**.")
            ->action('Accept Invitation', $url)
            ->line('This invitation link will expire in 7 days.')
            ->line('If you did not expect this invitation, you can ignore this email.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'user_invitation',
            'user_id' => $notifiable->id,
        ];
    }
}
