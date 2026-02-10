<?php

namespace App\Http\Controllers\API;

use App\Enums\ServiceTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreServiceRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Service;
use App\Providers\APIServiceProvider;
use App\Services\Filters\Elements\ServiceFilters;
use App\Transformers\ServiceTransformer;
use Illuminate\Http\JsonResponse;
use Spatie\Fractal\Fractal;

class ServicesController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * ServicesController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        if (!in_array(request()->type, ServiceTypes::list())) {
            abort(404);
        }
        $this->responder = $responder;
    }

    /**
     * @return mixed
     */
    public function index($type, ServiceFilters $serviceFilters)
    {
        $user = request()->user();

        $services = Service::when(request()->my_services, function ($q) use ($user) {
            $q->where("member_id", $user->id);
        })->when(!request()->my_services, function ($q) {
            $q->approved();
        })->type($type)->filter($serviceFilters)->paginate(APIServiceProvider::ItemsPerPage);

        $transformedServices = Fractal::create($services->items(), new ServiceTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($services, $transformedServices);
    }

    /**
     * @param Service $service
     * @return mixed
     */
    public function show($type, Service $service)
    {
        $service = Fractal::create($service, new ServiceTransformer())
            ->parseIncludes(["attachments"])
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respond($service);
    }

    /**
     * @param StoreServiceRequest $request
     * @return JsonResponse
     */
    public function store($type, StoreServiceRequest $request)
    {
        $service = $request->user()->services()->create($request->only([
                "name",
                "service_introducer",
                "category_id",
                "email",
                "whatsapp",
                "address",
                "latitude",
                "longitude",
                "short_description",
                "description"
            ]) + ["type" => $type]
        );
        if ($request->attachments) {
            $service->attachments()->createMany(
                collect($request->attachments)
                    ->map(fn($attachment) => ['attachment' => $attachment, "attachment_type" => $attachment->extension()])
            );
        }

        return $this->responder->respond(['message' => 'لقد تم اضافه الخدمة بنجاح!']);
    }

    /**
     * @param StoreServiceRequest $request
     * @return JsonResponse
     */
    public function update($type, Service $service, StoreServiceRequest $request)
    {
        if ($service->member_id != $request->user()->id) {
            return $this->responder->respondAuthorizationError();
        }

        $service->update($request->only([
            "name",
            "service_introducer",
            "category_id",
            "email",
            "whatsapp",
            "address",
            "latitude",
            "longitude",
            "short_description",
            "description"
        ]));

        if ($request->attachments) {
            $service->attachments()->createMany(
                collect($request->attachments)
                    ->map(fn($attachment) => ['attachment' => $attachment, "attachment_type" => $attachment->extension()])
            );
        }

        if ($request->deleted_attachments) {
            $service->attachments()->whereIn("id", $request->deleted_attachments)->delete();
        }


        return $this->responder->respond(['message' => 'لقد تم تحديث الخدمة بنجاح!']);
    }

    public function destroy($type, Service $service)
    {
        request()->user()->services()->where("id", $service->id)->delete();

        return $this->responder->respond(['message' => 'لقد تم حذف الخدمة بنجاح!']);
    }
}
