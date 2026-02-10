<?php

namespace App\Transformers;

use App\Models\Media;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class AttachmentTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param User $user
     * @return array
     */
    public function transform(Media $media): array
    {
        return [
            "id" => $media->id,
            "attachment" => Storage::disk('public')->url($media->attachment),
            "attachment_type" => $media->attachment_type,
        ];
    }
}
