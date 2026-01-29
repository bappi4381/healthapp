<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentBooked extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $appointment;

    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Appointment Booked - HealthApp')
                    ->greeting('Hello ' . $notifiable->name)
                    ->line('Your appointment has been successfully booked.')
                    ->line('Doctor: Dr. ' . $this->appointment->doctor->user->name)
                    ->line('Branch: ' . $this->appointment->branch->name)
                    ->line('Date: ' . $this->appointment->appointment_date->format('M d, Y h:i A'))
                    ->action('View Dashboard', route('patient.dashboard'))
                    ->line('Thank you for choosing HealthApp!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Appointment Booked',
            'message' => 'Your appointment with Dr. ' . $this->appointment->doctor->user->name . ' is scheduled for ' . $this->appointment->appointment_date->format('M d, Y h:i A'),
            'type' => 'appointment',
            'id' => $this->appointment->id
        ];
    }
}
