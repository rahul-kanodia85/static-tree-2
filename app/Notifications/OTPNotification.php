<?php

namespace App\Notifications;

use App\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

class OTPNotification extends Notification
{
    use Queueable;

    public $phone;

    public $token;

    /**
     * Create a new notification instance.
     *
     * @param $phone
     * @param $token
     */
    public function __construct($phone, $token)
    {
        $this->phone = $phone;
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', SmsChannel::class];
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
            ->subject(Lang::get('OTP'))
            ->line(Lang::get('You are receiving this email because we received a verification request for your account.'))
            ->line("OTP: " . $this->token)
            ->line(Lang::get('This code will expire in :count minutes.', ['count' => 10]))
            ->line(Lang::get('If you did not request OTP, no further action is required.'));
    }

    /**
     * @param $notifiable
     * @return array
     */
    public function toSms($notifiable)
    {
        if (!Str::contains($this->phone, '966'))
            $this->phone = '966' . ltrim($this->phone, 0);

        return [
            'phone' => $this->phone,
            'token' => $this->token,
        ];
    }
}
