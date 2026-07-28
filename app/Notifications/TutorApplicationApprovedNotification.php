<?php

namespace App\Notifications;

use App\Models\TutorMarketplace\TutorApplication;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TutorApplicationApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected TutorApplication $application,
        protected User $approvedBy
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🎉 Tutor Application Approved — Welcome to the Tutor Team!')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Great news! Your tutor application has been **approved** by ' . $this->approvedBy->name . '.')
            ->line('You are now an active tutor on the platform. Students can find and book you for tutoring sessions.')
            ->line('**Your Teaching Details:**')
            ->line('- Subjects: ' . implode(', ', (array) ($this->application->subjects ?? ['Not specified'])))
            ->line('- Teaching Mode: ' . ucfirst($this->application->teaching_mode))
            ->line('- Hourly Rate: ' . ($this->application->hourly_rate ? $this->application->hourly_rate . ' ' . $this->application->currency : 'Not set'))
            ->action('Go to Your Tutor Profile', config('app.frontend_url', config('app.url')) . '/tutor/profile')
            ->line('Thank you for joining our tutor community!')
            ->salutation('— ' . config('app.name') . ' Team');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'tutor_application_approved',
            'title' => 'Tutor Application Approved',
            'message' => 'Your tutor application has been approved by ' . $this->approvedBy->name . '. You are now an active tutor!',
            'application_id' => $this->application->id,
            'approved_by' => $this->approvedBy->id,
            'url' => '/tutor/profile',
        ];
    }
}
