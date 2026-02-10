<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberView extends Model
{
    use Filterable;

    /**
     * @var string
     */
    protected $table = 'member_views';

    /**
     * @var string[]
     */
    protected $fillable = ['member_id', 'viewed_by'];

    /**
     * @return BelongsTo
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @return BelongsTo
     */
    public function viewedBy()
    {
        return $this->belongsTo(Member::class, 'viewed_by');
    }
}
