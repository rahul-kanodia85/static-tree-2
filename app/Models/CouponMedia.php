<?php

namespace App\Models;

use App\Services\Traits\HasUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CouponMedia extends Model
{
    use HasUploads;

    /**
     * @var string
     */
    protected $table = 'coupon_media';

    /**
     * @var array
     */
    protected $fillable = ['coupon_id', 'file'];

    /**
     * @var string[]
     */
    protected static $uploads = ['file'];

    /**
     * @return BelongsTo
     */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
}
