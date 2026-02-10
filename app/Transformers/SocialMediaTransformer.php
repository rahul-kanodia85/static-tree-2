<?php

namespace App\Transformers;

use App\Models\SocialMedia;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class SocialMediaTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param SocialMedia $social_media
     * @return array
     */
    public function transform(SocialMedia $social_media)
    {


        return [
            'id' => $social_media->id,
            'title' => $social_media->title,
            'icon' => $social_media->icon
                ? Storage::disk('public')->url($social_media->icon)
                : null
        ];
    }
}
