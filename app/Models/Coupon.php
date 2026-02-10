<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use App\Services\Traits\Translatable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use Filterable, SoftDeletes, Translatable, HasUploads;

    /**
     * @var string
     */
    protected $table = 'coupons';

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['title', 'description'];

    /**
     * @var string[]
     */
    protected $fillable = [
        'store_id',
        'coupon_category_id',
        'code',
        'thumbnail',
        'start_date',
        'end_date',
        'using_count',
        'applied_for_all',
        'discount_percentage'
    ];

    /**
     * @var string[]
     */
    protected static $uploads = ['thumbnail'];

    /**
     * @return BelongsToMany
     */
    public function members()
    {
        return $this->belongsToMany(
            Member::class,
            'coupon_member',
            'coupon_id',
            'member_id'
        )->withTimestamps();
    }

    /**
     * @return BelongsTo
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * @return BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(CouponCategory::class);
    }

    /**
     * @return HasMany
     */
    public function consumptions()
    {
        return $this->hasMany(CouponConsumption::class);
    }

    /**
     * @return HasMany
     */
    public function media()
    {
        return $this->hasMany(CouponMedia::class);
    }

    /**
     * @return boolean
     */
    public function isValid(Member|null $member = null)
    {
        // Get the current date and time
        $currentDate = Carbon::now();

        // Check if the current date is between the start and end dates
        $isDateBetween = $currentDate->between(
            Carbon::createFromFormat('Y-m-d H:i:s', $this->start_date),
            Carbon::createFromFormat('Y-m-d H:i:s', $this->end_date),
        );
        if ($isDateBetween) {
            if ($this->applied_for_all) {
                return true;
            } elseif ($member && $this->familyMembers->contains('id', $member->id)) {
                $consumptions = $this->consumptions()->where('family_member_id', $member->id)->count();
                if ($this->using_count == -1 || $consumptions < $this->using_count) {
                    return true;
                }
            }
        }

        return false;
    }
}
