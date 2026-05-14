<?php

namespace App\Notifications;

use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WeatherAlertNotification extends Notification
{
    use Queueable;

    public function __construct(public Alert $alert)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $sensorName = $this->alert->sensor?->name ?? 'Unknown sensor';

        return (new MailMessage)
            ->subject('SkyMetrics weather alert: '.$this->alert->type)
            ->greeting('Weather alert detected')
            ->line('Sensor: '.$sensorName)
            ->line('Type: '.$this->alert->type)
            ->line('Message: '.$this->alert->message)
            ->line('Severity: '.$this->alert->severity)
            ->line('Current value: '.($this->alert->actual_value ?? 'n/a'))
            ->line('Threshold: '.($this->alert->threshold_value ?? 'n/a'))
            ->action('View Alerts', url('/dashboard'))
            ->line('Please review the alert as soon as possible.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'alert_id' => $this->alert->id,
            'sensor_id' => $this->alert->sensor_id,
            'sensor_name' => $this->alert->sensor?->name,
            'type' => $this->alert->type,
            'message' => $this->alert->message,
            'severity' => $this->alert->severity,
            'status' => $this->alert->status,
            'actual_value' => $this->alert->actual_value,
            'threshold_value' => $this->alert->threshold_value,
            'created_at' => $this->alert->created_at?->toIso8601String(),
        ];
    }
}
