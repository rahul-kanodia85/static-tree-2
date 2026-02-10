<?php

namespace App\Services\Filters\Elements;

use App\Services\Filters\Filters;
use Illuminate\Database\Eloquent\Builder;

class TreeFilters extends Filters
{

    /**
     * @param $value
     * @return Builder
     */
    public function name($value): Builder
    {
        return $this->builder->where('name', 'like', "$value%");
    }

    /**
     * @param $value
     * @return Builder
     */
    public function gender($value)
    {
        return $this->builder->where('gender', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function live($value)
    {
        return $this->builder->where('is_live', filter_var($value, FILTER_VALIDATE_BOOLEAN));
    }

    /**
     * @param $value
     * @return Builder
     */
    public function marital_status($value): Builder
    {
        return $this->builder->where('marital_status', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function branch($value): Builder
    {
        return $this->builder->where('branch_id', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function generation($value): Builder
    {
        return $this->builder->where('generation_id', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function path($value): Builder
    {
        return $this->builder->where('path', $value);
    }
}
