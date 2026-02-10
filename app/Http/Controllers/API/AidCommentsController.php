<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreAidCommentRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Aid;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AidCommentsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * AidCommentsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreAidCommentRequest $request
     * @return JsonResponse
     */
    public function store(Aid $aid, StoreAidCommentRequest $request): JsonResponse
    {
        $comment = $aid->comments()->create([
            'member_id' => Auth::guard('api')->id(),
            'comment' => $request->comment
        ]);

        if ($request->has('attachments')) {
            foreach ($request->attachments as $attachment)
                $comment->attachments()->create(['attachment' => $attachment]);
        }

        return $this->responder->respond(['message' => 'Comment has been added successfully.']);
    }
}
