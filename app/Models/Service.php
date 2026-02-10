<?php

namespace App\Models;

use App\Enums\NotificationType;
use App\Enums\ServiceTypes;
use App\Enums\Status;
use App\Notifications\ApplicationNotifications;
use App\Services\Traits\Filterable;
use App\Services\Traits\HasStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Service extends Model
{
    use Filterable, HasStatus;

    /**
     * @var string
     */
    protected $table = 'services';

    /**
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * @return BelongsTo
     */
    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * @return BelongsTo
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @param Builder $query
     * @param $type
     *
     * @return void
     */
    public function scopeType(Builder $query, $type)
    {
        $query->where("type", $type);
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::updating(function (Service $service) {
            $old_status = intval($service->getOriginal("status"));
            $new_status = intval($service->status);
            $member = $service->member;

            if ($member && ($new_status != $old_status) && $new_status != Status::PENDING->value) {
                if ($service->type == ServiceTypes::REQUESTED) {
                    $notification_content = match ($new_status) {
                        Status::ACCEPTED->value => [
                            "subject" => __("notifications.accept_requested_service.title"),
                            "message" => __("notifications.accept_requested_service.message"),
                            "type" => NotificationType::ACCEPT_REQUESTED_SERVICE->value
                        ],
                        Status::REJECTED->value => [
                            "subject" => __("notifications.reject_requested_service.title"),
                            "message" => __("notifications.reject_requested_service.message"),
                            "type" => NotificationType::REJECT_REQUESTED_SERVICE->value
                        ],
                    };
                } else {
                    $notification_content = match ($new_status) {
                        Status::ACCEPTED->value => [
                            "subject" => __("notifications.accept_offered_service.title"),
                            "message" => __("notifications.accept_offered_service.message"),
                            "type" => NotificationType::ACCEPT_OFFERED_SERVICE
                        ],
                        Status::REJECTED->value => [
                            "subject" => __("notifications.reject_offered_service.title"),
                            "message" => __("notifications.reject_offered_service.message"),
                            "type" => NotificationType::REJECT_OFFERED_SERVICE
                        ],
                    };
                }

                $notification = new ApplicationNotifications(
                    subject: $notification_content["subject"],
                    message: $notification_content["message"],
                    notifiable_id: $service->id,
                    notifiable_type: $notification_content["type"]
                );

                $member->notify($notification);
            }
        });
    }

    /**
     * @return HasMany
     */
    public function beneficiaries()
    {
        return $this->hasMany(ServiceBeneficiary::class);
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}
