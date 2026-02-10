<?php

namespace App\Transformers;


use App\Models\Message;
use Carbon\Carbon;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\NullResource;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class MessageTransformer extends TransformerAbstract
{
    /**
     * @var array|string[]
     */
    protected array $availableIncludes = ['comments'];

    /**
     * @var array|string[]
     */
    protected array $defaultIncludes = ['attachments', 'category'];

    /**
     * A Fractal transformer.
     *
     * @param Message $message
     * @return array
     */
    public function transform(Message $message)
    {
        Carbon::setLocale(request()->header('X-localization', 'ar'));

        return [
            'id' => $message->id,
            'name' => $message->name,
            'email' => $message->email,
            'phone' => $message->phone,
            'message' => $message->message,
            'status' => $message->status,
            'date' => $message->created_at->translatedFormat("Y/m/d"),
            'time' => $message->created_at->translatedFormat("h:m a")
        ];
    }

    /**
     * @param Message $message
     * @return Collection|Primitive
     */
    public function includeAttachments(Message $message)
    {
        return $message->attachments()->exists()
            ? $this->collection($message->attachments, new AttachmentTransformer)
            : $this->primitive(null);
    }

    /**
     * @param Message $message
     * @return Collection|Primitive
     */
    public function includeComments(Message $message)
    {
        return $message->comments()->exists()
            ? $this->collection(
                $message->comments()->orderBy('id', 'DESC')->get(),
                new MessageCommentTransformer()
            )
            : $this->primitive(null);
    }

    /**
     * @param Message $message
     * @return Item|Primitive
     */
    public function includeCategory(Message $message)
    {
        return $message->category()->exists()
            ? $this->item($message->category, new CategoriesTransformer())
            : $this->primitive(null);
    }
}
