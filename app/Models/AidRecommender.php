<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AidRecommender extends Model
{
    /**
     * @var string
     */
    protected $table = 'aid_recommenders';

    /**
     * @var array
     */
    protected $fillable = ['aid_id', 'name', 'phone'];

    /**
     * @return BelongsTo
     */
    public function aid()
    {
        return $this->belongsTo(Aid::class);
    }
}
