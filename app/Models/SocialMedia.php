<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SocialMedia extends Model
{
    use Translatable, HasUploads, Filterable;

    /**
     * @var string
     */
    protected $table = 'social_media';

    /**
     * @var string[]
     */
    protected $fillable = ['icon', 'status', 'url'];


    /**
     * @var string[]
     */
    protected $translatable_attributes = ['title'];

    /**
     * @var string[]
     */
    protected static $uploads = ['icon'];

    /**
     * @return BelongsToMany
     */
    public function members()
    {
        return $this->belongsToMany(Member::class, 'member_social_media')
            ->withPivot('link_value', 'status')
            ->withTimestamps();
    }
}
