<?php

namespace App\Models;

use App\Enums\NotificationType;
use App\Enums\Status;
use App\Notifications\ApplicationNotifications;
use App\Services\Traits\Filterable;
use App\Services\Traits\HasStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Aid extends Model
{
    use Filterable, HasStatus;

    /**
     * @var string
     */
    protected $table = 'aids';

    /**
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * @return BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * @return BelongsTo
     */
    public function aidType(): BelongsTo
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
     * @return HasMany
     */
    public function recommenders(): HasMany
    {
        return $this->hasMany(AidRecommender::class);
    }

    /**
     * @return HasMany
     */
    public function comments(): HasMany
    {
        return $this->hasMany(AidComment::class);
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    /**
     * @param Builder $query
     * @return void
     */
    public function scopeNotDeletedByUser(Builder $query)
    {
        $query->whereNull("deleted_by_user_at");
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::updating(function (Aid $aid) {
            $old_status = intval($aid->getOriginal("status"));
            $new_status = intval($aid->status);
            if ($new_status != $old_status && $new_status != Status::PENDING->value) {
                $family_member = $aid->member;
                $notification_content = match ($new_status) {
                    Status::ACCEPTED->value => [
                        "subject" => __("notifications.accept_aid.title"),
                        "message" => __("notifications.accept_aid.message"),
                        "type" => NotificationType::ACCEPT_AID->value
                    ],
                    Status::REJECTED->value => [
                        "subject" => __("notifications.reject_aid.title"),
                        "message" => __("notifications.reject_aid.message"),
                        "type" => NotificationType::REJECT_AID->value
                    ],
                };

                $notification = new ApplicationNotifications(
                    subject: $notification_content["subject"],
                    message: $notification_content["message"],
                    notifiable_id: $aid->id,
                    notifiable_type: $notification_content["type"]
                );

                $family_member->notify($notification);
            }
        });
    }

    /**
     * @param $value
     * @return void
     */
    public function setNumBoysAttribute($value)
    {
        $convertedValue = $this->convertArabicNumeralsToEnglishNumerals($value);

        // Ensure the value is stored as an integer
        $this->attributes['num_boys'] = (int)$convertedValue;
    }

    /**
     * @param $value
     * @return void
     */
    public function setNumGirlsAttribute($value)
    {
        // Convert Arabic numerals to English numerals
        $convertedValue = $this->convertArabicNumeralsToEnglishNumerals($value);

        // Ensure the value is stored as an integer
        $this->attributes['num_girls'] = (int)$convertedValue;
    }

    /**
     * @param $value
     * @return void
     */
    public function setAgeAttribute($value)
    {
        // Convert Arabic numerals to English numerals
        $convertedValue = $this->convertArabicNumeralsToEnglishNumerals($value);

        // Ensure the value is stored as an integer
        $this->attributes['age'] = $convertedValue;
    }

    /**
     * @param $value
     * @return void
     */
    public function setNationalIdAttribute($value)
    {
        // Convert Arabic numerals to English numerals
        $convertedValue = $this->convertArabicNumeralsToEnglishNumerals($value);

        // Ensure the value is stored as an integer
        $this->attributes['national_id'] = $convertedValue;
    }

    /**
     * @param $value
     * @return void
     */
    public function setRentValueAttribute($value)
    {
        // Convert Arabic numerals to English numerals
        $convertedValue = $this->convertArabicNumeralsToEnglishNumerals($value);

        // Ensure the value is stored as an integer
        $this->attributes['rent_value'] = $convertedValue;
    }

    /**
     * @param $value
     * @return void
     */
    public function setPhoneAttribute($value)
    {
        // Convert Arabic numerals to English numerals
        $convertedValue = $this->convertArabicNumeralsToEnglishNumerals($value);

        // Ensure the value is stored as an integer
        $this->attributes['phone'] = $convertedValue;
    }

    /**
     * @param $value
     * @return void
     */
    public function setInsuranceValueAttribute($value)
    {
        // Convert Arabic numerals to English numerals
        $convertedValue = $this->convertArabicNumeralsToEnglishNumerals($value);

        // Ensure the value is stored as an integer
        $this->attributes['insurance_value'] = $convertedValue;
    }

    /**
     * @param $value
     * @return array|string|string[]
     */
    private function convertArabicNumeralsToEnglishNumerals($value): string|array
    {
        // Convert Arabic numerals to English numerals
        $arabicNumbers = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        return str_replace($arabicNumbers, $englishNumbers, $value);
    }
}
