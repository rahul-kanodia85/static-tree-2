<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class MessageComment extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'message_comments';

    /**
     * @var string[]
     */
    protected $fillable = ['message_id', 'user_id', 'member_id', 'comment'];

    /**
     * @return BelongsTo
     */
    public function message()
    {
        return $this->belongsTo(Message::class);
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
