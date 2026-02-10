<?php

namespace App\Enums;

enum MemberStatuses: int
{
    case REJECTED = 0;
    case ACCEPTED = 1;
    case PENDING = 2;

    /**
     * @return array
     */
    public static function list()
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Return English/Arabic label, specifically.
     */
    public function toLabel($local): string
    {
        return trans('aks.status_list.' . $this->value, [], $local);
    }
}
