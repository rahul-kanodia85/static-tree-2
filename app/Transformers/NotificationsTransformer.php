<?php

namespace App\Transformers;

use Carbon\Carbon;
use Illuminate\Notifications\DatabaseNotification;
use League\Fractal\TransformerAbstract;

class NotificationsTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @return array
     */
    public function transform(DatabaseNotification $notification)
    {
        Carbon::setLocale(request()->header('X-localization', 'ar'));
        $notification_type = $notification->data['type'];

        return [
            'id' => $notification->id,
            'title' => __("notifications.$notification_type.title", [], request()->header('X-localization', 'ar')),
            'message' => __("notifications.$notification_type.message", [], request()->header('X-localization', 'ar')),
            'notifiable_id' => $notification->data['id'] ?? null,
            'notifiable_type' => $notification_type,
            'is_read' => (bool)$notification->read_at,
            'created_at' => $notification->created_at,
            'since' => $notification->created_at->diffForHumans(),
        ];
    }
}
