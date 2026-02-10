<?php

namespace App\Enums;

enum DeviceStatuses: int
{
    case ACTIVE = 1;
    case INACTIVE = 0;

    /**
     * @return array
     */
    public static function list()
    {
        return array_column(self::cases(), 'value');
    }
}
