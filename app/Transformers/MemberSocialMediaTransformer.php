<?php

namespace App\Transformers;

use App\Models\SocialMedia;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class MemberSocialMediaTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer for SocialMedia in the context of a Member-SocialMedia relationship.
     *
     * @param SocialMedia $socialMedia
     * @return array
     */
    public function transform(SocialMedia $socialMedia)
    {
        return [
            'id' => $socialMedia->id,
            'title' => $socialMedia->title,
            'icon' => $socialMedia->icon ? Storage::disk('public')->url($socialMedia->icon) : null,
            'url' => ($socialMedia->url ? (rtrim($socialMedia->url, '/') . '/') : '') . ltrim($socialMedia->pivot->link_value, '/'),
            'actual_url' => null
        ];
    }
}
