<?php

namespace App\Transformers;

use App\Models\Category;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use League\Fractal\Resource\Item;
use League\Fractal\TransformerAbstract;
use Alkoumi\LaravelHijriDate\Hijri;

class CommentsTransformer extends TransformerAbstract
{
    /**
     * Include resources without needing it to be requested.
     */
    protected array $defaultIncludes = ["member"];

    /**
     * A Fractal transformer.
     *
     * @param Category $category
     * @return array
     */
    public function transform(Comment $comment)
    {
        return [
            'id' => $comment->id,
            'text' => $comment->text,
            'created_at' => [
                'date' => [
                    'year' => Hijri::Date('Y', $comment->created_at),
                    'month' => Hijri::Date('F', $comment->created_at),
                    'day' => Hijri::Date('j', $comment->created_at)
                ],
                'time' => [
                    'hour' => $comment->created_at->format('h:i'),
                    'zone' => $comment->created_at->format('A') === 'AM' ? 'ص' : 'م'
                ],
            ],
            'owned_by_authenticated_user' => Auth::guard('api')->id() == $comment->member->id
        ];
    }

    /**
     * @param Comment $comment
     * @return Item
     */
    public function includeMember(Comment $comment)
    {
        return $this->item($comment->member, new MembersTransformer());
    }
}
