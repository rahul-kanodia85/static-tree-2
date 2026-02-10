<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceBeneficiary extends Model
{
    use Filterable;

    /**
     * @var string
     */
    protected $table = 'service_beneficiaries';

    /**
     * @var string[]
     */
    protected $fillable = ['service_id', 'member_id', 'viewed', 'mail_sent'];

    /**
     * @return BelongsTo
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * @return BelongsTo
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
