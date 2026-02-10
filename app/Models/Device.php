<?php

namespace App\Models;

use App\Enums\DeviceStatuses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class Device extends Model
{
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'devices';

    /**
     * @var string[]
     */
    protected $fillable = ['member_id', 'player_id', 'type', 'status'];

    /**
     * @var \class-string[]
     */
    protected $casts = [
        'status' => DeviceStatuses::class,
    ];

    /**
     * Specifies the user's FCM token
     *
     * @return array
     */
    public function routeNotificationForFcm(): array
    {
        return [$this->player_id];
    }

    /**
     * @return BelongsTo
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
