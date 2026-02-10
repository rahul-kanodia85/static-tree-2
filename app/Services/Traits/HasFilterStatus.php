<?php

namespace App\Services\Traits;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;

trait HasFilterStatus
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
     * @return mixed
     */
    public function accepted()
    {
        return $this->builder->where("status", Status::ACCEPTED->value);
    }

    /**
     * @return mixed
     */
    public function pending()
    {
        return $this->builder->where("status", Status::PENDING->value);
    }

    /**
     * @return mixed
     */
    public function rejected()
    {
        return $this->builder->where("status", Status::REJECTED->value);
    }
}
