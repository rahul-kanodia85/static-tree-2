<?php

namespace App\Enums;

enum MaritalStatus: int
{
    case MARRIED = 1;
    case DIVORCED = 2;
    case WIDOW = 3;
    case DEAD = 4;
    case SINGLE = 5;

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
    public function toLabel($gender, $local): string
    {
        return trans("aks.marital_status.$gender." . $this->value, [], $local);
    }
}
