<?php

namespace App\Models;

use App\Services\Traits\HasUploads;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerAttachment extends Model
{
    use HasFactory, HasUploads;

    /**
     * @var string
     */
    protected $table = 'volunteer_attachments';

    /**
     * @var string[]
     */
    protected $fillable = ['volunteer_id', 'attachment'];

    /**
     * @var string[]
     */
    protected static $uploads = ['attachment'];

    /**
     * @return BelongsTo
     */
    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class, 'volunteer_id');
    }
}
