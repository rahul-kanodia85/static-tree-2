<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\Message;
use App\Providers\APIServiceProvider;
use App\Transformers\MessageTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\Fractal\Fractal;

class MessagesController extends Controller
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
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $messages = Auth::guard('api')->user()
            ->messages()
            ->orderBy('id', 'DESC')
            ->paginate(APIServiceProvider::ItemsPerPage);

        $transformedMessages = Fractal::create($messages->items(), new MessageTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($messages, $transformedMessages);
    }

    /**
     * Show the form for creating a new resource .
     *
     * @return JsonResponse
     */
    public function show(Message $message): JsonResponse
    {
        return $this->responder->respond(
            Fractal::create($message, new MessageTransformer())
                ->withResourceName('data')
                ->parseIncludes(['comments'])
                ->toArray()
        );
    }
}
