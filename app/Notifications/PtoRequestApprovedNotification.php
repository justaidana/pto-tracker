<?php

namespace App\Notifications;

use App\Models\PtoRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PtoRequestApprovedNotification extends Notification implements ShouldQueue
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
        $this->ptoRequest->load('ptoType', 'approver');

        $url = route('staff.pto-requests.show', $this->ptoRequest);

        return (new MailMessage)
            ->subject('Your PTO Request Has Been Approved')
            ->greeting("Hello {$notifiable->name}!")
            ->line('Great news! Your PTO request has been approved.')
            ->line("**Type:** {$this->ptoRequest->ptoType->name}")
            ->line("**Dates:** {$this->ptoRequest->start_date->format('M d, Y')} - {$this->ptoRequest->end_date->format('M d, Y')}")
            ->line("**Hours:** {$this->ptoRequest->hours_requested}")
            ->line("**Approved by:** {$this->ptoRequest->approver->name}")
            ->action('View Request', $url)
            ->line('Remember to mark your PTO as taken once you have used it.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'pto_request_approved',
            'pto_request_id' => $this->ptoRequest->id,
            'approved_by' => $this->ptoRequest->approved_by,
        ];
    }
}
