<?php

namespace App\Services\Filters\Elements;

use App\Enums\Status;
use App\Services\Filters\Filters;
use Illuminate\Database\Eloquent\Builder;

class MembersFilters extends Filters
{
    /**
     * @param $value
     * @return Builder
     */
    public function status($value): Builder
    {
        if (method_exists($this, $value)) {
            return $this->$value();
        }
        return $this->builder;
    }

    /**
     * @param $value
     * @return Builder
     */
    public function branch($value): Builder
    {
        return $this->builder->whereIn("branch_id", is_array($value) ? $value : [$value]);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function pending(): Builder
    {
        return $this->builder->where("status", Status::PENDING);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function rejected(): Builder
    {
        return $this->builder->where("status", Status::REJECTED);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function accepted(): Builder
    {
        return $this->builder->where("status", Status::ACCEPTED);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function not_pending(): Builder
    {
        return $this->builder->where("status", "!=", Status::PENDING);
    }

    /**
     * @param $value
     * @return Builder
     */
    public function search($value): Builder
    {
        return $this->builder->where('name', 'like', '%' . $value . '%');
    }

    /**
     * @param $value
     * @return Builder
     */
    public function name($value): Builder
    {
        return $this->builder->where('name', 'like', '%' . $value . '%');
    }

    /**
     * @param $value
     * @return Builder
     */
    public function phone($value): Builder
    {
        return $this->builder->where('phone', 'like', '%' . $value . '%');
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
