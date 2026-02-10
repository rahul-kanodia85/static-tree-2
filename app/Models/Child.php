<?php

namespace App\Models;

use App\Enums\MemberGender;
use App\Enums\NotificationType;
use App\Enums\Status;
use App\Notifications\ApplicationNotifications;
use App\Services\Traits\Filterable;
use App\Services\Traits\HasStatus;
use App\Services\Traits\Requestable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Child extends Model
{
    use Filterable, HasStatus, Requestable;

    /**
     * @var string
     */
    protected $table = 'children';

    /**
     * @var array
     */
    protected $fillable = [
        'member_id',
        'gender',
        'name',
        'marital_status',
        'birth_date',
        'status'
    ];

    /**
     * @param Builder $query
     * @return void
     */
    public function scopeSons(Builder $query)
    {
        $query->where("gender", MemberGender::MALE);
    }

    /**
     * @param Builder $query
     * @return void
     */
    public function scopeDaughters(Builder $query)
    {
        $query->where("gender", MemberGender::FEMALE);
    }

    /**
     * @return BelongsTo
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }


    /**
     * @return HasOne
     */
    public function wife()
    {
        return $this->hasOne(ChildWife::class);
    }

    /**
     * @return HasOne
     */
    public function husband()
    {
        return $this->hasOne(ChildHusband::class);
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::updating(function (Child $child) {
            $old_status = intval($child->getOriginal("status"));
            $new_status = intval($child->status);
            if ($new_status != $old_status && $new_status != Status::PENDING->value) {
                $member = $child->member;
                $notification_content = match ($new_status) {
                    Status::ACCEPTED->value => [
                        "subject" => __("notifications.accept_child.title"),
                        "message" => __("notifications.accept_child.message"),
                        "type" => NotificationType::ACCEPT_CHILD->value
                    ],
                    Status::REJECTED->value => [
                        "subject" => __("notifications.reject_child.title"),
                        "message" => __("notifications.reject_child.message"),
                        "type" => NotificationType::REJECT_CHILD->value
                    ],
                };

                $notification = new ApplicationNotifications(
                    subject: $notification_content["subject"],
                    message: $notification_content["message"],
                    notifiable_id: $child->id,
                    notifiable_type: $notification_content["type"]
                );

                $member->notify($notification);
            }
        });
    }
}
