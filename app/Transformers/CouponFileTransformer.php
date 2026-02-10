<?php

namespace App\Transformers;

use App\Models\CouponMedia;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class CouponFileTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param CouponMedia $media
     * @return array
     */
    public function transform(CouponMedia $media)
    {
        return [
            'id' => $media->id,
            'file' => $media->file
                ? Storage::disk('public')->url($media->file)
                : null
        ];
    }
}
