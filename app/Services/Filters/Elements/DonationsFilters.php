<?php

namespace App\Services\Filters\Elements;

use App\Services\Filters\Filters;
use Illuminate\Database\Eloquent\Builder;

class DonationsFilters extends Filters
{
    /**
     * Filter by donation_type_id
     *
     * @param $value
     * @return Builder
     */
    public function donation_type_id($value): Builder
    {
        return $this->builder->where('donation_type_id', $value);
    }

    /**
     * Filter by type (donation or subscription)
     *
     * @param $value
     * @return Builder
     */
    public function type($value): Builder
    {
        return $this->builder->where('type', $value);
    }

    /**
     * Filter by date from
     *
     * @param $value
     * @return Builder
     */
    public function date_from($value): Builder
    {
        return $this->builder->whereDate('created_at', '>=', $value);
    }

    /**
     * Filter by date to
     *
     * @param $value
     * @return Builder
     */
    public function date_to($value): Builder
    {
        return $this->builder->whereDate('created_at', '<=', $value);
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

