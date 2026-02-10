<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donation extends Model
{
    use Filterable, HasUploads;

    /**
     * @var string
     */
    protected $table = 'donations';

    /**
     * @var string[]
     */
    protected $fillable = [
        'member_id',
        'donation_type_id',
        'type',
        'number_of_shares',
        'number_of_months',
        'fixed_amount',
        'notes',
        'total_amount',
        'payment_receipt',
    ];

    /**
     * @var string[]
     */
    protected static $uploads = [
        'payment_receipt'
    ];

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
    public function donationType(): BelongsTo
    {
        return $this->belongsTo(DonationType::class);
    }

    /**
     * @return HasMany
     */
    public function subscribers(): HasMany
    {
        return $this->hasMany(SubscriptionSubscriber::class);
    }
}

