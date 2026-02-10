<?php

namespace App\Notifications;


use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Yusef\Channels\FirebaseChannel;
use Yusef\Channels\FirebaseMessage;

class ApplicationNotifications extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var null
     */
    private $subject;

    /**
     * @var null
     */
    private $message;

    /**
     * @var null
     */
    private $notifiable_id;

    /**
     * @var null
     */
    private $notifiable_type;

    /**
     * @var null
     */
    private $endpoint;

    /**
     * @var null
     */
    private $addons_data;



    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($subject, $message, $notifiable_id, $notifiable_type, $endpoint = null, $addons_data = [])
    {
        $this->subject = $subject;
        $this->message = $message;
        $this->notifiable_id = $notifiable_id;
        $this->notifiable_type = $notifiable_type;
        $this->endpoint = $endpoint;
        $this->addons_data = $addons_data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database', FirebaseChannel::class];
    }

    /**
     * @param $notifiable
     * @return FirebaseMessage
     */
    public function toFcm($notifiable)
    {
        $message = new FirebaseMessage();
        $message
            ->title($this->subject)
            ->body($this->message)
            ->data([
                'id' => $this->notifiable_id,
                'type' => $this->notifiable_type,
                'subject' => $this->subject,
                'message' => $this->message,
                'endpoint' => $this->endpoint,
                "addons_data" => $this->addons_data
            ])
            ->priority(FirebaseMessage::PRIORITY_HIGH)
            ->to($notifiable->devices()->pluck("player_id")->toArray());

        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'title' => $this->subject,
            'message' => $this->message,
            'id' => $this->notifiable_id,
            'type' => $this->notifiable_type,
            "addons_data" => $this->addons_data
        ];
    }
}
