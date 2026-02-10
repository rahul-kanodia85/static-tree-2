<?php

namespace App\Models;

use App\Enums\NotificationType;
use App\Enums\Status;
use App\Notifications\ApplicationNotifications;
use App\Services\Traits\Filterable;
use App\Services\Traits\HasStatus;
use App\Services\Traits\Requestable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChildHusband extends Model
{
    use Filterable, HasStatus, Requestable;

    /**
     * @var string
     */
    protected $table = 'child_husbands';

    /**
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * @return BelongsTo
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @return BelongsTo
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::updating(function (ChildHusband $child_husband) {
            $old_status = intval($child_husband->getOriginal("status"));
            $new_status = intval($child_husband->status);
            $member = $child_husband->member;
            if ($member && ($new_status != $old_status) && $new_status != Status::PENDING->value) {
                $notification_content = match ($new_status) {
                    Status::ACCEPTED->value => [
                        "subject" => __("notifications.accept_child.title"),
                        "message" => __("notifications.accept_child.message"),
                        "type" => NotificationType::ACCEPT_CHILD_HUSBAND->value
                    ],
                    Status::REJECTED->value => [
                        "subject" => __("notifications.reject_child.title"),
                        "message" => __("notifications.reject_child.message"),
                        "type" => NotificationType::REJECT_CHILD_HUSBAND->value
                    ],
                };

                $notification = new ApplicationNotifications(
                    subject: $notification_content["subject"],
                    message: $notification_content["message"],
                    notifiable_id: $child_husband->id,
                    notifiable_type: $notification_content["type"]
                );

                $member->notify($notification);
            }
        });
    }
}
