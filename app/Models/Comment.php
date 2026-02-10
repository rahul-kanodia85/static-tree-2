<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    /**
     * @var string
     */
    protected $table = 'comments';

    /**
     * @var string[]
     */
    protected $fillable = ['member_id', 'text', 'status', 'model_id', 'model_type'];

    /**
     * @return BelongsTo
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @param Builder $q
     * @return void
     */
    public function scopeApproved(Builder $query): void
    {
        $query->where("status", Status::ACCEPTED);
    }

    /**
     * @return MorphTo
     */
    public function commentable()
    {
        return $this->morphTo("model");
    }
}
