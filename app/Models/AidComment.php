<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class AidComment extends Model
{
    /**
     * @var string
     */
    protected $table = 'aid_comments';

    /**
     * @var string[]
     */
    protected $fillable = ['aid_id', 'user_id', 'member_id', 'comment'];

    /**
     * @return BelongsTo
     */
    public function aid()
    {
        return $this->belongsTo(Aid::class);
    }

    /**
     * @return BelongsTo
     */
    public function admin()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}
