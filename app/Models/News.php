<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class News extends Model
{
    use HasUploads, Filterable, Translatable;

    /**
     * @var string
     */
    protected $table = 'news';

    /**
     * @var array
     */
    protected $fillable = [
        'thumbnail',
        'icon',
        'category_id',
        'release_date',
        'longitude',
        'latitude',
        'view_type'
    ];

    /**
     * @var string[]
     */
    protected $translatable_attributes = [
        'title',
        'description',
        'first_text',
        'second_text'
    ];

    /**
     * @var string[]
     */
    protected static $uploads = [
        'thumbnail',
        'icon'
    ];

    /**
     * @return BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany
     */
    public function images()
    {
        return $this->hasMany(NewsImage::class);
    }

    /**
     * @return MorphMany
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    /**
     * @return Attribute
     */
    protected function location(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => [
                'latitude' => $attributes['latitude'],
                'longitude' => $attributes['longitude']
            ],
            set: fn (array $value) => [
                'latitude' => $value['latitude'],
                'longitude' => $value['longitude']
            ],
        );
    }

    /**
     * @param $q
     * @return mixed
     */
    public function scopeSearch($q)
    {
        if (request()->category_id)
            $q->where('category_id', request('category_id'));

        return $q;
    }
}
