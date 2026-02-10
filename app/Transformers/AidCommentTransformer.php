<?php

namespace App\Transformers;

use App\Models\AidComment;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\NullResource;
use League\Fractal\TransformerAbstract;

class AidCommentTransformer extends TransformerAbstract
{
    /**
     * Include resources without needing it to be requested.
     */
    protected array $defaultIncludes = ['attachments'];

    /**
     * A Fractal transformer.
     *
     * @param AidComment $comment
     * @return array
     */
    public function transform(AidComment $comment)
    {
        return [
            'id' => $comment->id,
            'comment' => $comment->comment,
            'is_admin' => $comment->user_id ? true : false,
            'date' => $comment->created_at->translatedFormat("Y/m/d"),
            'time' => $comment->created_at->translatedFormat("h:m a")
        ];
    }

    /**
     * @param AidComment $comment
     * @return Collection|NullResource
     */
    public function includeAttachments(AidComment $comment)
    {
        return $comment->attachments()->exists()
            ? $this->collection($comment->attachments, new AttachmentTransformer)
            : $this->null();
    }
}
