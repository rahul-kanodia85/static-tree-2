<?php

namespace App\Transformers;

use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class CouponsTransformer extends TransformerAbstract
{
    /**
     * @var array|string[]
     */
    protected array $defaultIncludes = [
        'category'
    ];

    /**
     * @var array|string[]
     */
    protected array $availableIncludes = [
        'files'
    ];

    /**
     * A Fractal transformer.
     *
     * @param Coupon $coupon
     * @return array
     */
    public function transform(Coupon $coupon)
    {
        return [
            'id' => $coupon->id,
            'thumbnail' => ($coupon->thumbnail ? Storage::disk('public')->url($coupon->thumbnail) : null),
            'title' => $coupon->title,
            'description' => $coupon->description,
            'url' => rtrim(env('APP_URL'), '/') . '/coupons?fmi=' . encrypt(Auth::guard('api')->id()) . '&coupon_code=' . $coupon->code,
            'code' => $coupon->code,
            'start_date' => $coupon->start_date,
            'end_date' => $coupon->end_date,
            'using_count' => $coupon->using_count,
            'applied_for_all' => $coupon->applied_for_all,
            'discount_percentage' => $coupon->discount_percentage,
            'address' => [
                'text' => $coupon->store->address,
                'latitude' => $coupon->store->latitude,
                'longitude' => $coupon->store->longitude,
            ]
        ];
    }

    /**
     * @param Coupon $coupon
     * @return Item
     */
    public function includeCategory(Coupon $coupon)
    {
        return $this->item($coupon->category, new CouponCategoryTransformer());
    }

    /**
     * @param Coupon $coupon
     * @return Collection|Primitive
     */
    public function includeFiles(Coupon $coupon)
    {
        return $coupon->media
            ? $this->collection($coupon->media, new CouponFileTransformer())
            : $this->primitive(null);
    }
}
