<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Store extends Model
{
    use Translatable, Filterable;

    /**
     * @var string
     */
    protected $table = 'stores';

    /**
     * @var string[]
     */
    protected $fillable = [
        'family_store',
        'address',
        'latitude',
        'longitude'
    ];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name'];

    /**
     * @return HasOne
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'store_id');
    }

    /**
     * @return HasMany
     */
    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class);
    }
}
