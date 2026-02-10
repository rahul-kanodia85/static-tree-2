<?php

namespace App\Services\Filters\Elements;

use App\Services\Filters\Filters;
use Illuminate\Database\Eloquent\Builder;

class PersonFilters extends Filters
{
    /**
     * @param $value
     * @return Builder
     */
    public function name($value): Builder
    {
        return $this->builder->where('name', 'like', "%$value%");
    }

    /**
     * @param $value
     * @return Builder
     */
    public function branch_id($value): Builder
    {
        return $this->builder->where('branch_id', $value);
    }
}
