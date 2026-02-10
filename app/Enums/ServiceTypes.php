<?php

namespace App\Enums;

enum ServiceTypes: int
{
    case OFFERED = 1;
    case REQUESTED = 2;

    /**
     * @return array
     */
    public static function list()
    {
        return array_column(self::cases(), 'value');
    }
}
