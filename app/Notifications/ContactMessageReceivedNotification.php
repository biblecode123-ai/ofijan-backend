<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/**
 * Emails support when someone uses the "Contact us" form. Sent only when
 * CONTACT_NOTIFY_EMAIL is set (config: mail.contact.notify_address).
 */
class ContactMessageReceivedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactMessage $contactMessage)
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $m = $this->contactMessage;
        $subject = $m->subject ? Str::limit($m->subject, 80) : 'No subject';

        return (new MailMessage)
            ->subject('Contact form: ' . $subject)
            ->replyTo($m->email, $m->name)
            ->line("From: {$m->name} <{$m->email}>")
            ->line('Signed-in user ID: ' . ($m->user_id ?? 'not signed in'))
            ->line('Subject: ' . ($m->subject ?? '(none)'))
            ->line('Message:')
            ->line($m->message)
            ->line("Reference: contact message #{$m->id}. Reply to this email to answer the sender.");
    }
}
