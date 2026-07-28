<?php

namespace App\Notifications;

use App\Models\TutorMarketplace\TutorApplication;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TutorApplicationRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected TutorApplication $application,
        protected User $rejectedBy,
        protected string $reason
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tutor Application Update')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('After careful review, your tutor application has been **rejected**.')
            ->line('**Reason for rejection:**')
            ->line($this->reason)
            ->line('You are welcome to address the feedback above and submit a new application.')
            ->action('Submit New Application', config('app.frontend_url', config('app.url')) . '/become-tutor')
            ->line('If you have any questions, please contact our support team.')
            ->salutation('— ' . config('app.name') . ' Team');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'tutor_application_rejected',
            'title' => 'Tutor Application Rejected',
            'message' => 'Your tutor application has been reviewed and was not approved. Reason: ' . $this->reason,
            'application_id' => $this->application->id,
            'reason' => $this->reason,
            'url' => '/become-tutor',
        ];
    }
}
