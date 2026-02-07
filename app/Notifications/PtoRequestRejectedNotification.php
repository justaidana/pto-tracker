<?php

namespace App\Notifications;

use App\Models\PtoRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PtoRequestRejectedNotification extends Notification implements ShouldQueue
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
            ->subject('Your PTO Request Has Been Rejected')
            ->greeting("Hello {$notifiable->name},")
            ->line('Unfortunately, your PTO request has been rejected.')
            ->line("**Type:** {$this->ptoRequest->ptoType->name}")
            ->line("**Dates:** {$this->ptoRequest->start_date->format('M d, Y')} - {$this->ptoRequest->end_date->format('M d, Y')}")
            ->line("**Reason:** {$this->ptoRequest->rejection_reason}")
            ->line("**Reviewed by:** {$this->ptoRequest->approver->name}")
            ->action('View Request', $url)
            ->line('Please contact your manager if you have any questions.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'pto_request_rejected',
            'pto_request_id' => $this->ptoRequest->id,
            'rejected_by' => $this->ptoRequest->approved_by,
        ];
    }
}
