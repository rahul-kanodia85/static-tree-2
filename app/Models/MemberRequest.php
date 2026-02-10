<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MemberRequest extends Model
{
    use Filterable, HasStatus;

    /**
     * @var string
     */
    protected $table = 'member_requests';

    /**
     * @var array
     */
    protected $guarded = ['id'];


    /**
     * @return MorphTo
     */
    public function requestable()
    {
        return $this->morphTo("requestable");
    }
}
