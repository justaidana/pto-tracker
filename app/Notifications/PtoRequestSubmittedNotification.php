<?php

namespace App\Notifications;

use App\Models\PtoRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PtoRequestSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public PtoRequest $ptoRequest
    ) {}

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
        $this->ptoRequest->load('user', 'ptoType');

        $url = route('manager.approvals.show', $this->ptoRequest);

        return (new MailMessage)
            ->subject('New PTO Request Pending Approval')
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$this->ptoRequest->user->name} has submitted a PTO request that requires your approval.")
            ->line("**Type:** {$this->ptoRequest->ptoType->name}")
            ->line("**Dates:** {$this->ptoRequest->start_date->format('M d, Y')} - {$this->ptoRequest->end_date->format('M d, Y')}")
            ->line("**Hours:** {$this->ptoRequest->hours_requested}")
            ->action('Review Request', $url)
            ->line('Please review and approve or reject this request.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'pto_request_submitted',
            'pto_request_id' => $this->ptoRequest->id,
            'user_id' => $this->ptoRequest->user_id,
        ];
    }
}
