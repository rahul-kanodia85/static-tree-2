<?php

namespace App\Transformers;

use App\Models\News;
use App\Models\NewsImage;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class NewsImagesTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param News $news
     * @return array
     */
    public function transform(NewsImage $image)
    {
        return [
            'id' => $image->id,
            'image' => Storage::disk('public')->url($image->image)
        ];
    }
}
