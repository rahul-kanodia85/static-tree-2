<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionSubscriber extends Model
{
    use Filterable;

    /**
     * @var string
     */
    protected $table = 'subscription_subscribers';

    /**
     * @var string[]
     */
    protected $fillable = [
        'donation_id',
        'name',
        'phone',
        'city_id',
        'branch_id',
    ];

    /**
     * @return BelongsTo
     */
    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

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
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}

