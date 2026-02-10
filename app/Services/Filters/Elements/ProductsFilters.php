<?php

namespace App\Services\Filters\Elements;

use App\Services\Filters\Filters;
use Illuminate\Database\Eloquent\Builder;

class ProductsFilters extends Filters
{
    /**
     * Filter by product_type_id (type_id)
     *
     * @param $value
     * @return Builder
     */
    public function type_id($value): Builder
    {
        return $this->builder->where('product_type_id', $value);
    }

    /**
     * Filter by product_type_id (alias for type_id)
     *
     * @param $value
     * @return Builder
     */
    public function product_type_id($value): Builder
    {
        return $this->builder->where('product_type_id', $value);
    }

    /**
     * Sort by id
     *
     * @param $value
     * @return Builder
     */
    public function sort($value): Builder
    {
        if (!in_array($value, ['asc', 'desc'])) {
            $value = 'desc';
        }

        return $this->builder->orderBy('id', $value);
    }
}

