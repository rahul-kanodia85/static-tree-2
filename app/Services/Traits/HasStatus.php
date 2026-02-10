<?php

namespace App\Services\Traits;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;

trait HasStatus
{
    /**
     * @param Builder $query
     * @return void
     */
    public function scopeApproved(Builder $query)
    {
        $query->where("status", Status::ACCEPTED);
    }

    /**
     * @param Builder $query
     * @return void
     */
    public function scopePending(Builder $query)
    {
        $query->where("status", Status::PENDING);
    }

    /**
     * @param Builder $query
     * @return void
     */
    public function scopeRejected(Builder $query)
    {
        $query->where("status", Status::REJECTED);
    }

    /**
     * @return bool
     */
    public function isApproved()
    {
        return $this->status == Status::ACCEPTED;
    }

    /**
     * @return bool
     */
    public function isPending()
    {
        return $this->status == Status::PENDING;
    }

    /**
     * @return bool
     */
    public function isRejected()
    {
        return $this->status == Status::REJECTED;
    }
}
