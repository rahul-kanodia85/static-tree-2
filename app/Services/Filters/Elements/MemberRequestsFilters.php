<?php

namespace App\Services\Filters\Elements;

use App\Enums\MemberRequestTypes;
use App\Models\Child;
use App\Models\ChildHusband;
use App\Models\ChildWife;
use App\Models\DeathCase;
use App\Models\Newborn;
use App\Models\Wife;
use App\Services\Filters\Filters;
use App\Services\Traits\HasFilterStatus;
use Illuminate\Database\Eloquent\Builder;

class MemberRequestsFilters extends Filters
{
    use HasFilterStatus;

    /**
     * @param $value
     * @return Builder
     */
    public function type($value): Builder
    {
        $requestable_type = match ($value) {
            MemberRequestTypes::CHILD->value => ['App\\Models\\Child'],
            MemberRequestTypes::CHILD_WIFE->value => ['App\\Models\\ChildWife'],
            MemberRequestTypes::CHILD_HUSBAND->value => ['App\\Models\\ChildHusband'],
            MemberRequestTypes::WIVES->value => ['App\\Models\\Wife'],
            MemberRequestTypes::DEATHS->value => ['App\\Models\\DeathCase'],
            MemberRequestTypes::BORN->value => ['App\\Models\\Newborn'],
            default => [],
        };

        return $requestable_type ? $this->builder->whereIn('requestable_type', $requestable_type) : $this->builder;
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
