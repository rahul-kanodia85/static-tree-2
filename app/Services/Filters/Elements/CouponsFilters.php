<?php

namespace App\Services\Filters\Elements;

use App\Services\Filters\Filters;
use Illuminate\Database\Eloquent\Builder;

class CouponsFilters extends Filters
{
    /**
     * @param $value
     * @return Builder
     */
    public function code($value): Builder
    {
        return $this->builder->where('code', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function for_family($value): Builder
    {
        return $this->builder->whereHas('store', function ($q) use ($value) {
            $q->where('family_store', ($value == 'true' || $value == 'yes' ? 1 : 0));
        });
    }

    /**
     * @param $value
     * @return Builder
     */
    public function coupon_category_id($value): Builder
    {
        return $this->builder->where('coupon_category_id', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function applied_for_all($value): Builder
    {
        return $this->builder->where('applied_for_all', ($value == 'true' ? 1 : 0));
    }

    /**
     * @param $value
     * @return Builder
     */
    public function start_date_from($value): Builder
    {
        return $this->builder->whereDate('start_date', '>=', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function start_date_to($value): Builder
    {
        return $this->builder->whereDate('start_date', '<=', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function end_date_from($value): Builder
    {
        return $this->builder->whereDate('end_date', '>=', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function end_date_to($value): Builder
    {
        return $this->builder->whereDate('end_date', '<=', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function sort($value): Builder
    {
        if (!in_array($value, ['asc', 'desc']))
            $value = 'desc';

        return $this->builder->orderBy('id', $value);
    }
}
