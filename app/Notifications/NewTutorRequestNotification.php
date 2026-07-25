<?php

namespace App\Notifications;

use App\Models\TutorMarketplace\TutorRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewTutorRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected TutorRequest $request) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('📩 New Tutor Request — Review Needed')
            ->greeting('Hello Admin!')
            ->line('A new tutor request has been submitted.')
            ->line('**Requester:** ' . $this->request->requester_full_name)
            ->line('**Phone:** ' . $this->request->requester_phone)
            ->line('**Email:** ' . ($this->request->requester_email ?? 'Not provided'))
            ->line('**Subject:** ' . $this->request->subject)
            ->line('**Grade Level:** ' . $this->request->grade_level)
            ->line('**Learning Goal:** ' . ucfirst(str_replace('_', ' ', $this->request->learning_goal)))
            ->line('**Teaching Mode:** ' . ucfirst($this->request->teaching_mode))
            ->action('View Request & Recommendations', config('app.admin_url', config('app.url')) . '/admin/tutor-marketplace/requests/' . $this->request->id)
            ->line('The system has automatically generated tutor recommendations for this request.')
            ->salutation('— ' . config('app.name') . ' System');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'new_tutor_request',
            'title' => 'New Tutor Request',
            'message' => $this->request->requester_full_name . ' is requesting a tutor for ' . $this->request->subject . ' (Grade ' . $this->request->grade_level . ').',
            'request_id' => $this->request->id,
            'subject' => $this->request->subject,
            'url' => '/admin/tutor-marketplace/requests/' . $this->request->id,
        ];
    }
}
