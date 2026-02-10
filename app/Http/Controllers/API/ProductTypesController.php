<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\ProductType;
use Illuminate\Http\JsonResponse;

class ProductTypesController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * ProductTypesController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * Get list of all product types
     *
     * @return JsonResponse
     */
    public function index()
    {
        // Check feature flag
        if (!config('features.donation-store-feature', false)) {
            return $this->responder->respondWithError(
                __('aks.donation_feature_not_enabled'),
                403
            );
        }

        $productTypes = ProductType::all();

        $data = $productTypes->map(function ($productType) {
            return [
                'id' => $productType->id,
                'name' => $productType->name,
            ];
        })->toArray();

        return $this->responder->respond(['data' => $data]);
    }
}

