<?php

namespace App\Notifications;

use App\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

class ReportMailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var int $viewsCount
     */
    public int $viewsCount;

    /**
     * @var string
     */
    private $local;

    /**
     * Create a new notification instance.
     *
     * @param $viewsCount
     * @param $local
     */
    public function __construct($viewsCount, $local)
    {
        $this->viewsCount = $viewsCount;
        $this->local = $local;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(Lang::get('aks.Views Report', [], $this->local))
            ->greeting(Lang::get('aks.greeting_mail', ['name' => $notifiable->name], $this->local))
            ->line(Lang::get('aks.We are excited to inform you that your profile has been viewed by', ['views' => $this->viewsCount], $this->local))
            ->line(Lang::get('aks.Thank you for being a valued customer.', [], $this->local))
            ->salutation(Lang::get('aks.Best regards', ['name' => Lang::get('aks.' . env('APP_NAME'), [], $this->local)], $this->local));
    }
}
