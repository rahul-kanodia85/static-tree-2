<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlbumFile extends Model
{
    use HasUploads, Filterable;

    /**
     * @var string
     */
    protected $table = 'album_files';

    /**
     * @var array
     */
    protected $fillable = ['album_id', 'file'];

    /**
     * @var string[]
     */
    protected static $uploads = ['file'];

    /**
     * @return BelongsTo
     */
    public function album()
    {
        return $this->belongsTo(Album::class);
    }
}
