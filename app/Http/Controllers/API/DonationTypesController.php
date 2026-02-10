<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\DonationType;
use Illuminate\Http\JsonResponse;

class DonationTypesController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * DonationTypesController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * Get list of all donation types
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        // Check feature flag
        if (!config('features.donation-store-feature', false)) {
            return $this->responder->respondWithError(
                __('aks.donation_feature_not_enabled'),
                403
            );
        }

        $donationTypes = DonationType::all();

        $data = $donationTypes->map(function ($donationType) {
            return [
                'id' => $donationType->id,
                'name' => $donationType->name('ar'), // Get Arabic name
                'type' => $donationType->type,
            ];
        })->toArray();

        return $this->responder->respond(['data' => $data]);
    }
}

