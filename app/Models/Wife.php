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

class Wife extends Model
{
    use Filterable, HasStatus, Requestable;

    /**
     * @var string
     */
    protected $table = 'wives';

    /**
     * @var array
     */
    protected $fillable = [
        'member_id',
        'wife_member_id',
        'full_name',
        'family_name',
        'status',
        'marital_status',
        'marriage_date'
    ];

    /**
     * @return BelongsTo
     */
    public function husband(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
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
        static::updating(function (Wife $wife) {
            $old_status = intval($wife->getOriginal("status"));
            $new_status = intval($wife->status);
            $member = $wife->husband;
            if ($new_status != $old_status && $new_status != Status::PENDING->value) {
                $notification_content = match ($new_status) {
                    Status::ACCEPTED->value => [
                        "subject" => __("notifications.accept_wife.title"),
                        "message" => __("notifications.accept_wife.message"),
                        "type" => NotificationType::ACCEPT_WIFE->value
                    ],
                    Status::REJECTED->value => [
                        "subject" => __("notifications.reject_wife.title"),
                        "message" => __("notifications.reject_wife.message"),
                        "type" => NotificationType::REJECT_WIFE->value
                    ],
                };

                $notification = new ApplicationNotifications(
                    subject: $notification_content["subject"],
                    message: $notification_content["message"],
                    notifiable_id: $wife->id,
                    notifiable_type: $notification_content["type"]
                );

                $member->notify($notification);
            }
        });
    }
}
