<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreMessageCommentRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class MessageCommentsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * MessagesController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreMessageCommentRequest $request
     * @return JsonResponse
     */
    public function store(Message $message, StoreMessageCommentRequest $request): JsonResponse
    {
        $comment = $message->comments()->create([
            'member_id' => Auth::guard('api')->id(),
            'comment' => $request->comment
        ]);

        if ($request->has('attachments')) {
            foreach ($request->attachments as $attachment)
                $comment->attachments()->create(['attachment' => $attachment, "attachment_type" => $attachment->extension()]);
        }

        $message->update(['status' => 0]);

        return $this->responder->respond([
            'data' => ['message' => 'Comment has been added successfully.']
        ]);
    }
}
