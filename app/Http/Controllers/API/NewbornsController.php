<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreNewbornRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Newborn;
use App\Providers\APIServiceProvider;
use App\Transformers\NewbornTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\Fractal\Fractal;

class NewbornsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * NewbornsController constructor.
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
        $newborns = Auth::guard('api')->user()->newborn()->paginate(APIServiceProvider::ItemsPerPage);

        $transformedNewborns = Fractal::create($newborns->items(), new NewbornTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($newborns, $transformedNewborns);
    }

    /**
     * @param StoreNewbornRequest $request
     * @return JsonResponse
     */
    public function store(StoreNewbornRequest $request)
    {
        Newborn::create(
            $request->only([
                'name',
                'birthdate',
                'father_name',
                'mother_name',
                'branch_id',
                'host_branch_id',
                'gender',
                'relation',
                'contact_phone'
            ]) + ['member_id' => Auth::guard('api')->id()]
        );

        return $this->responder->respond(['message' => 'لقد تم اضافه المولود بنجاح!']);
    }
}
