<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\Aid;
use App\Models\MemberRequest;
use App\Providers\APIServiceProvider;
use App\Services\Filters\Elements\MemberRequestsFilters;
use App\Transformers\MemberRequestTransformer;
use Spatie\Fractal\Fractal;

class MemberRequestsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * FamilyMembersController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return mixed
     */
    public function index(MemberRequestsFilters $filter)
    {
        $requests = request()->user()->requests()->filter($filter)->paginate(APIServiceProvider::ItemsPerPage);

        $transformed_requests = Fractal::create($requests->items(), new MemberRequestTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($requests, $transformed_requests);
    }

    /**
     * @param Aid $aid
     * @return mixed
     */
    public function show(MemberRequest $request)
    {
        $member_request_data = Fractal::create($request, new MemberRequestTransformer())
            ->parseIncludes(["requestable_data"])
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respond($member_request_data);
    }
}
