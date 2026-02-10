<?php

namespace App\Enums;

enum DonationTypeEnum: string
{
    case DONATION = "donation";
    case SUBSCRIPTION = "subscription";

    /**
     * @return array
     */
    public static function list()
    {
        return array_column(self::cases(), 'value');
    }
}

