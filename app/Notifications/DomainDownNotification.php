<?php

namespace App\Notifications;

use App\Models\Domain;
use App\Models\DomainCheck;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DomainDownNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Domain $domain,
        private readonly DomainCheck $check,
    ) {
        //
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Domain monitor alert: '.$this->domain->url)
            ->line('Domain check failed for '.$this->domain->url.'.')
            ->line('Checked at: '.$this->check->checked_at->toDateTimeString())
            ->line('Response time: '.$this->check->response_time_ms.' ms');

        if ($this->check->status_code !== null) {
            $message->line('HTTP status: '.$this->check->status_code);
        }

        if ($this->check->error) {
            $message->line('Error: '.$this->check->error);
        }

        return $message->action('Open dashboard', route('domains.show', $this->domain));
    }
}
