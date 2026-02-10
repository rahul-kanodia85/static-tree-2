<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Library extends Model
{
    use HasUploads, Filterable, Translatable;

    /**
     * @var string
     */
    protected $table = 'libraries';

    /**
     * @var array
     */
    protected $fillable = ['thumbnail', 'type'];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name'];

    /**
     * @var string[]
     */
    protected static $uploads = ['thumbnail'];

    /**
     * @return HasMany
     */
    public function albums()
    {
        return $this->hasMany(Album::class);
    }
}
