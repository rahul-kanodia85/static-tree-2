<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ServiceBeneficiariesController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * ServiceBeneficiariesController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @param Service $service
     *
     * @return JsonResponse
     */
    public function store(Service $service)
    {
        if ($service->beneficiaries->contains('member_id', Auth::guard('api')->id()))
            return $this->responder->respond(['message' => 'لا يمكن طلب الخدمة مرة اخري']);

        $service->beneficiaries()->create(['member_id' => Auth::guard('api')->id()]);

        return $this->responder->respond(['message' => 'لقد تم إرسال الطلب بنجاح!']);
    }
}
