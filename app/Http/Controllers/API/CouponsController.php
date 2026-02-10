<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\Coupon;
use App\Providers\APIServiceProvider;
use App\Services\Filters\Elements\CouponsFilters;
use App\Transformers\CouponsTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\Fractal\Fractal;

class CouponsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * CouponsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @param CouponsFilters $couponsFilters
     * @return JsonResponse
     */
    public function index(CouponsFilters $couponsFilters): JsonResponse
    {
        $coupons = Coupon::where(function ($q) {
            $q->where('applied_for_all', 1)->orWhereHas('members', function ($q) {
                $q->where('member_id', Auth::guard('api')->id());
            });
        })->filter($couponsFilters)->paginate(APIServiceProvider::ItemsPerPage);

        $transformedCoupons = Fractal::create($coupons->items(), new CouponsTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($coupons, $transformedCoupons);
    }

    /**
     * @param Coupon $coupon
     * @return mixed
     */
    public function show(Coupon $coupon)
    {
        $coupon = Fractal::create($coupon, new CouponsTransformer())
            ->withResourceName('data')
            ->parseIncludes(['files'])
            ->toArray();

        return $this->responder->respond($coupon);
    }
}
