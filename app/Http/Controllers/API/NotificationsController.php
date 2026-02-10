<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Providers\APIServiceProvider;
use App\Transformers\NotificationsTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use Spatie\Fractal\Fractal;

class NotificationsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * NotificationsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $notifications = Auth::user()->notifications()->paginate(APIServiceProvider::ItemsPerPage);

        $transformed_notifications = Fractal::create($notifications->items(), new NotificationsTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($notifications, $transformed_notifications);
    }

    /**
     * Mark specific notification as read.
     */
    public function markAsRead(DatabaseNotification $notification)
    {
        Auth::guard('api')->user()
            ->notifications()
            ->where("id", $notification->id)
            ->update(['read_at' => now()]);

        return $this->responder->respond(['message' => "لقد تم التحديث  بنجاح !"]);
    }
}
