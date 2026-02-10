<?php

namespace App\Models;

use App\Enums\NotificationType;
use App\Enums\Status;
use App\Notifications\ApplicationNotifications;
use App\Services\Traits\Filterable;
use App\Services\Traits\Requestable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeathCase extends Model
{
    use Filterable, Requestable;

    /**
     * @var string
     */
    protected $table = 'death_cases';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'death_date',
        'relation',
        'member_id',
        'branch_id',
        'status',
        'burial_location_longitude',
        'burial_location_latitude',
        'burial_location'
    ];

    /**
     * @return BelongsTo
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @return BelongsTo
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * @return Attribute
     */
    protected function location(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => [
                'burial_location_latitude' => $attributes['latitude'],
                'burial_location_longitude' => $attributes['longitude']
            ],
            set: fn (array $value) => [
                'burial_location_latitude' => $value['latitude'],
                'burial_location_longitude' => $value['longitude']
            ],
        );
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::updating(function (DeathCase $death_case) {
            $old_status = intval($death_case->getOriginal("status"));
            $new_status = intval($death_case->status);
            $member = $death_case->member;
            if ($member && ($new_status != $old_status) && $new_status != Status::PENDING->value) {
                $notification_content = match ($new_status) {
                    Status::ACCEPTED->value => [
                        "subject" => __("notifications.accept_death_case.title"),
                        "message" => __("notifications.accept_death_case.message"),
                        "type" => NotificationType::ACCEPT_DEATH_CASE->value
                    ],
                    Status::REJECTED->value => [
                        "subject" => __("notifications.reject_death_case.title"),
                        "message" => __("notifications.reject_death_case.message"),
                        "type" => NotificationType::REJECT_DEATH_CASE->value
                    ],
                };
                $notification = new ApplicationNotifications(
                    subject: $notification_content["subject"],
                    message: $notification_content["message"],
                    notifiable_id: $death_case->id,
                    notifiable_type: $notification_content["type"]
                );
                $member->notify($notification);
            }
        });
    }
}
