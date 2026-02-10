<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Album extends Model
{
    use HasUploads, Filterable, Translatable;

    /**
     * @var string
     */
    protected $table = 'albums';

    /**
     * @var array
     */
    protected $fillable = ['thumbnail', 'date', 'library_id', 'is_pined'];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name', 'description'];

    /**
     * @var string[]
     */
    protected static $uploads = ['thumbnail'];

    /**
     * @return BelongsTo
     */
    public function library()
    {
        return $this->belongsTo(Library::class);
    }

    /**
     * @return HasMany
     */
    public function files()
    {
        return $this->hasMany(AlbumFile::class);
    }

    /**
     * @return MorphMany
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }
}
