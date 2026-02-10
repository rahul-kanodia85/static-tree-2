<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreVolunteerRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\VolunteerJob;
use Illuminate\Http\JsonResponse;

class VolunteersController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * VolunteersController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @param VolunteerJob $volunteer_job
     * @param StoreVolunteerRequest $request
     *
     * @return JsonResponse
     */
    public function store(VolunteerJob $volunteer_job, StoreVolunteerRequest $request): JsonResponse
    {
        $volunteer = $volunteer_job->volunteers()->create($request->except('attachments'));

        if ($request->has('attachments') && count($request->attachments)) {
            foreach ($request->attachments as $attachment)
                $volunteer->attachments()->create(['attachment' => $attachment]);
        }

        return $this->responder->respond(['message' => 'تم إرسال الطلب بنجاح!']);
    }
}
