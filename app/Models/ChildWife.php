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

class ChildWife extends Model
{
    use Filterable, HasStatus, Requestable;

    /**
     * @var string
     */
    protected $table = 'child_wives';

    /**
     * @var array
     */
    protected $guarded = ['id'];


    /**
     * @return BelongsTo
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }


    /**
     * @return BelongsTo
     */
    public function husband(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }


    /**
     * @return BelongsTo
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'wife_member_id');
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::updating(function (ChildWife $child_wife) {
            $old_status = intval($child_wife->getOriginal("status"));
            $new_status = intval($child_wife->status);
            $member = $child_wife->member;
            if ($member && ($new_status != $old_status) && $new_status != Status::PENDING->value) {
                $notification_content = match ($new_status) {
                    Status::ACCEPTED->value => [
                        "subject" => __("notifications.accept_child_wife.title"),
                        "message" => __("notifications.accept_child_wife.message"),
                        "type" => NotificationType::ACCEPT_CHILD_WIFE->value
                    ],
                    Status::REJECTED->value => [
                        "subject" => __("notifications.reject_child_wife.title"),
                        "message" => __("notifications.reject_child_wife.message"),
                        "type" => NotificationType::REJECT_CHILD_WIFE->value
                    ],
                };

                $notification = new ApplicationNotifications(
                    subject: $notification_content["subject"],
                    message: $notification_content["message"],
                    notifiable_id: $child_wife->id,
                    notifiable_type: $notification_content["type"]
                );

                $member->notify($notification);
            }
        });
    }
}
