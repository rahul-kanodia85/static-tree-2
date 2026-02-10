<?php

namespace App\Services\Filters\Elements;

use App\Services\Filters\Filters;
use Illuminate\Database\Eloquent\Builder;

class ServiceFilters extends Filters
{
    /**
     * @param $value
     * @return Builder
     */
    public function status($value): Builder
    {
        return $this->builder->where('status', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function name($value): Builder
    {

        return $this->builder->where('name', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function service_type($value): Builder
    {
        return $this->builder->where('service_type_id', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function service_introducer($value): Builder
    {
        return $this->builder->where('service_introducer', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function date_from($value): Builder
    {
        return $this->builder->whereDate('created_at', '>=', $value);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function date_to($value): Builder
    {
        return $this->builder->whereDate('created_at', '<=', $value);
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
