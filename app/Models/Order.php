<?php

namespace App\Models;

use App\Enums\OrderStatusEnum;
use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use Filterable, HasUploads;

    /**
     * @var string
     */
    protected $table = 'orders';

    /**
     * @var string[]
     */
    protected $fillable = [
        'name',
        'phone',
        'product_id',
        'delivery_address',
        'lat',
        'long',
        'notes',
        'quantity',
        'status',
        'payment_receipt',
    ];

    /**
     * @var string[]
     */
    protected static $uploads = [
        'payment_receipt'
    ];

    /**
     * @var array
     */
    protected $casts = [
        'status' => OrderStatusEnum::class,
        'lat' => 'decimal:8',
        'long' => 'decimal:8',
        'quantity' => 'integer',
    ];

    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate total amount (price * quantity)
     *
     * @return float
     */
    public function getTotalAmountAttribute(): float
    {
        return $this->product ? ($this->product->price * $this->quantity) : 0;
    }
}

