<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use Filterable, HasUploads, Translatable;

    /**
     * @var string
     */
    protected $table = 'categories';

    /**
     * @var string[]
     */
    protected $fillable = ['icon', 'type', 'required_attachments', 'order'];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name'];

    /**
     * @var string[]
     */
    protected static $uploads = ['icon'];

    /**
     * @return HasMany
     */
    public function news()
    {
        return $this->hasMany(News::class);
    }

    /**
     * @param Builder $query
     * @param $type
     *
     * @return void
     */
    public function scopeType(Builder $query, $type)
    {
        $query->where("type", $type);
    }
}
