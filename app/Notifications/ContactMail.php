<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactMail extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail( $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("📩 New Contact Form Submission from {$this->details['first_name']} {$this->details['last_name']}")
            ->greeting("Hello Titan,")
            ->line("You’ve received a new message from the Contact Us form on SYTITAN website:")
            ->line("**Customer Name:** {$this->details['first_name']} {$this->details['last_name']}")
            ->line("** Email:** {$this->details['email']}")
            ->line("**Phone:** {$this->details['phone']}")
            ->line("**Message:** {$this->details['message']}")
            ->action('Reply to Email', "mailto:{$this->details['email']}")
            ->line("Thanks,")
            ->line("SYTITAN Website");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
