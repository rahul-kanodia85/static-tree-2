<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreDeathCaseRequest;
use App\Http\Requests\API\StoreNewbornRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\DeathCase;
use App\Providers\APIServiceProvider;
use App\Transformers\DeathCasesTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\Fractal\Fractal;

class DeathCasesController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * DeathCasesController constructor.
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
        $deathCases = Auth::guard('api')->user()->deathCase()->paginate(APIServiceProvider::ItemsPerPage);

        $transformedDeathCases = Fractal::create($deathCases->items(), new DeathCasesTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($deathCases, $transformedDeathCases);
    }

    /**
     * @param StoreNewbornRequest $request
     * @return JsonResponse
     */
    public function store(StoreDeathCaseRequest $request)
    {
        DeathCase::create(
            $request->only(['name', 'death_date', 'branch_id', 'relation', 'burial_location_longitude', 'burial_location_latitude', 'burial_location'])
            +
            ['member_id' => Auth::guard('api')->id()]
        );

        return $this->responder->respond(['message' => 'لقد تم اضافه المتوفي بنجاح!']);
    }
}
