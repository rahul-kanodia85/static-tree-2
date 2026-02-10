<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreNewsCommentRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Comment;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NewsCommentsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * NewsCommentsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @param News $news
     * @param StoreNewsCommentRequest $request
     * @return JsonResponse
     */
    public function store(News $news, StoreNewsCommentRequest $request): JsonResponse
    {
        $news->comments()->create(['text' => $request->comment] + ["member_id" => $request->user()->id]);

        return $this->responder->respond(['message' => 'Comment has been added successfully.']);
    }

    /**
     * @param News $news
     * @param Comment $comment
     * @return JsonResponse
     */
    public function destroy(News $news, Comment $comment): JsonResponse
    {
        if ($comment->member->id != Auth::id())
            return $this->responder->respondAuthorizationError();

        $news->comments()->where('id', $comment->id)->delete();

        return $this->responder->respond(['message' => 'تم حذف التعليق بنجاح!']);
    }
}
