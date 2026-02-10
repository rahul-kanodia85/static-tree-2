<?php

namespace App\Services\Filters\Elements;

use App\Enums\OrderStatusEnum;
use App\Services\Filters\Filters;
use Illuminate\Database\Eloquent\Builder;

class OrdersFilters extends Filters
{
    /**
     * Filter by status (current or finished)
     *
     * @param $value
     * @return Builder
     */
    public function status($value): Builder
    {
        if ($value === 'current') {
            return $this->builder->whereIn('status', OrderStatusEnum::currentStatuses());
        } elseif ($value === 'finished') {
            return $this->builder->whereIn('status', OrderStatusEnum::finishedStatuses());
        } else {
            // Specific status
            return $this->builder->where('status', $value);
        }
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

