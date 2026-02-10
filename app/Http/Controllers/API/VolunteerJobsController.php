<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\VolunteerJob;
use App\Providers\APIServiceProvider;
use App\Transformers\VolunteerJobTransformer;
use Spatie\Fractal\Fractal;

class VolunteerJobsController extends Controller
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
    public function index()
    {
        $volunteer_jobs = VolunteerJob::paginate(APIServiceProvider::ItemsPerPage);

        $transformedFamilyMembers = Fractal::create($volunteer_jobs->items(), new VolunteerJobTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($volunteer_jobs, $transformedFamilyMembers);
    }

    /**
     * @param VolunteerJob $volunteer_job
     * @return mixed
     */
    public function show(VolunteerJob $volunteer_job)
    {
        $volunteer_job = Fractal::create($volunteer_job, new VolunteerJobTransformer())
            ->parseIncludes(["steps", "attachments"])
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respond($volunteer_job);
    }
}
