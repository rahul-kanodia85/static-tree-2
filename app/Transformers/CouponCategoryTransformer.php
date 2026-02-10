<?php

namespace App\Transformers;

use App\Models\CouponCategory;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class CouponCategoryTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param CouponCategory $category
     * @return array
     */
    public function transform(CouponCategory $category)
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'icon' => $category->icon
                ? Storage::disk('public')->url($category->icon)
                : null,
        ];
    }
}
