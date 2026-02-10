<?php

namespace App\Enums;

enum HouseStatus: int
{
    case RENT = 1;
    case OWN = 2;

    /**
     * @return array
     */
    public static function list()
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Return English label, specifically.
     */
    public function toLabel($local): string
    {
        return trans('aks.house_status_list.' . $this->value, [], $local);
    }
}
