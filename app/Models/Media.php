<?php

namespace App\Models;

use App\Services\Traits\HasUploads;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasUploads;

    /**
     * @var string
     */
    protected $table = 'media';

    /**
     * @var string[]
     */
    protected $fillable = ['mediable_id', 'mediable_type', 'attachment', 'attachment_type'];

    /**
     * @var string[]
     */
    protected static $uploads = ['attachment'];
}
