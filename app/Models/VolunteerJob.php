<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class VolunteerJob extends Model
{
    use HasFactory, HasUploads, Translatable, Filterable;

    /**
     * @var string
     */
    protected $table = 'volunteer_jobs';

    /**
     * @var string[]
     */
    protected $fillable = ['phone', 'cost', 'image', 'google_map_link'];

    /**
     * @var string[]
     */
    protected static $uploads = ['image'];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['title', 'description', 'steps', 'address'];

    /**
     * @return HasMany
     */
    public function volunteers()
    {
        return $this->hasMany(Volunteer::class);
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}
