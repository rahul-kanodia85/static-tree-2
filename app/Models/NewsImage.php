<?php

namespace App\Models;

use App\Services\Traits\HasUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsImage extends Model
{
    use HasUploads;

    /**
     * @var string
     */
    protected $table = 'news_images';

    /**
     * @var string[]
     */
    protected $fillable = ['news_id', 'image'];

    /**
     * @var string[]
     */
    protected static $uploads = [
        'image'
    ];

    /**
     * @return BelongsTo
     */
    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
