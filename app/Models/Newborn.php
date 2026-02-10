<?php

namespace App\Models;

use App\Enums\NotificationType;
use App\Enums\Status;
use App\Notifications\ApplicationNotifications;
use App\Services\Traits\Filterable;
use App\Services\Traits\Requestable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Newborn extends Model
{
    use HasFactory, Filterable, Requestable;

    /**
     * @var string
     */
    protected $table = 'newborns';

    /**
     * @var array
     */
    protected $fillable = [
        'member_id',
        'name',
        'birthdate',
        'father_name',
        'mother_name',
        'status',
        'branch_id',
        'host_branch_id',
        'gender',
        'relation',
        'contact_phone'
    ];

    /**
     * @return BelongsTo
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::updating(function (Newborn $new_born) {
            $old_status = intval($new_born->getOriginal("status"));
            $new_status = intval($new_born->status);
            if ($new_status != $old_status && $new_status != Status::PENDING->value) {
                $member = $new_born->member;
                $notification_content = match ($new_status) {
                    Status::ACCEPTED->value => [
                        "subject" => __("notifications.accept_new_born.title"),
                        "message" => __("notifications.accept_new_born.message"),
                        "type" => NotificationType::ACCEPT_NEW_BORN->value
                    ],
                    Status::REJECTED->value => [
                        "subject" => __("notifications.reject_new_born.title"),
                        "message" => __("notifications.reject_new_born.message"),
                        "type" => NotificationType::REJECT_NEW_BORN->value
                    ],
                };

                $notification = new ApplicationNotifications(
                    subject: $notification_content["subject"],
                    message: $notification_content["message"],
                    notifiable_id: $new_born->id,
                    notifiable_type: $notification_content["type"]
                );
                $member->notify($notification);
            }
        });
    }
}
