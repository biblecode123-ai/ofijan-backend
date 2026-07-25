<?php

namespace App\Notifications;

use App\Models\TutorMarketplace\TutorAssignment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TutorAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected TutorAssignment $assignment,
        protected User $assignedBy
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $request = $this->assignment->request;

        return (new MailMessage)
            ->subject('📋 New Tutoring Assignment — Action Required')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You have been assigned as a tutor for a new request.')
            ->line('**Student:** ' . ($request->requester_full_name ?? 'Not specified'))
            ->line('**Subject:** ' . ($request->subject ?? 'Not specified'))
            ->line('**Grade Level:** ' . ($request->grade_level ?? 'Not specified'))
            ->line('**Teaching Mode:** ' . ucfirst($request->teaching_mode ?? 'Not specified'))
            ->line('**Agreed Rate:** ' . $this->assignment->agreed_hourly_rate . ' ETB/hr')
            ->line('**Start Date:** ' . ($this->assignment->start_date ? $this->assignment->start_date->format('M d, Y') : 'To be confirmed'))
            ->action('View Assignment Details', config('app.frontend_url', config('app.url')) . '/tutor/assignments/' . $this->assignment->id)
            ->line('Please contact the student to schedule your first session.')
            ->salutation('— ' . config('app.name') . ' Team');
    }

    public function toArray($notifiable): array
    {
        $request = $this->assignment->request;

        return [
            'type' => 'tutor_assigned',
            'title' => 'New Tutoring Assignment',
            'message' => 'You have been assigned to tutor ' . ($request->requester_full_name ?? 'a student') . ' in ' . ($request->subject ?? 'their subject') . '.',
            'assignment_id' => $this->assignment->id,
            'request_id' => $this->assignment->tutor_request_id,
            'assigned_by' => $this->assignedBy->id,
            'url' => '/tutor/assignments/' . $this->assignment->id,
        ];
    }
}
