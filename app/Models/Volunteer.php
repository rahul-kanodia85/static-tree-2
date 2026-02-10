<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Volunteer extends Model
{
    use HasFactory, Filterable;

    /**
     * @var string
     */
    protected $table = 'volunteers';

    /**
     * @var string[]
     */
    protected $fillable = ['volunteer_job_id', 'name', 'email', 'address', 'phone', 'service_description', 'viewed', 'mail_sent'];

    /**
     * @return BelongsTo
     */
    public function job()
    {
        return $this->belongsTo(VolunteerJob::class, 'volunteer_job_id');
    }

    /**
     * @return HasMany
     */
    public function attachments()
    {
        return $this->hasMany(VolunteerAttachment::class, 'volunteer_id');
    }
}
