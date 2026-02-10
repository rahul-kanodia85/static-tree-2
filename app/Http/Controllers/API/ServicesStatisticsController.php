<?php

namespace App\Http\Controllers\API;

use App\Enums\ServiceIntroducersTypes;
use App\Enums\ServiceTypes;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\Service;
use Illuminate\Http\Request;

class ServicesStatisticsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * ServicesStatisticsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @param Service $service
     * @return mixed
     */
    public function index(Request $request)
    {
        $requested_services_of_companies = Service::type(ServiceTypes::REQUESTED)->approved()->where("service_introducer", ServiceIntroducersTypes::COMPANY)->count();
        $requested_services_of_institutions = Service::type(ServiceTypes::REQUESTED)->approved()->where("service_introducer", ServiceIntroducersTypes::INSTITUTION)->count();
        $requested_services = $requested_services_of_companies + $requested_services_of_institutions;

        $offered_services_of_companies = Service::type(ServiceTypes::OFFERED)->approved()->where("service_introducer", ServiceIntroducersTypes::COMPANY)->count();
        $offered_services_of_institutions = Service::type(ServiceTypes::OFFERED)->approved()->where("service_introducer", ServiceIntroducersTypes::INSTITUTION)->count();
        $offered_services = $offered_services_of_companies + $offered_services_of_institutions;

        $my_requested_services = $request->user()->services()->type(ServiceTypes::REQUESTED)->count();

        $my_offered_services = $request->user()->services()->type(ServiceTypes::OFFERED)->count();

        return $this->responder->respond([
            "data" => compact([
                "requested_services_of_companies",
                "requested_services_of_institutions",
                "requested_services",
                "offered_services_of_companies",
                "offered_services_of_institutions",
                "offered_services",
                "my_requested_services",
                "my_offered_services"
            ])
        ]);
    }
}
