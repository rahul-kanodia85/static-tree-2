<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\CouponCategory;
use App\Transformers\CouponCategoryTransformer;
use App\Transformers\CustomDataSerializer;
use Illuminate\Http\JsonResponse;
use Spatie\Fractal\Fractal;

class CouponCategoriesController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * CouponCategoriesController constructor.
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
        $categories = Fractal::create(CouponCategory::all(), new CouponCategoryTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respond($categories);
    }
}
