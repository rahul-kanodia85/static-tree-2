<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CouponConsumption extends Model
{
    /**
     * @var string
     */
    protected $table = 'coupon_consumptions';

    /**
     * @var string[]
     */
    protected $fillable = ['member_id', 'coupon_id'];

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
    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }
}
