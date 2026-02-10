<?php

namespace App\Http\Controllers\API\Tree;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\Generation;
use App\Transformers\GenerationsTransformer;
use Illuminate\Http\JsonResponse;
use Spatie\Fractal\Fractal;

class GenerationsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * GenerationsController constructor.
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
        $generations = Fractal::create(Generation::all(), GenerationsTransformer::class)->toArray();

        return response()->json($generations);
    }
}
