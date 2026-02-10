<?php

namespace App\Enums;

enum MemberGender: int
{
    case MALE = 0;
    case FEMALE = 1;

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
        return trans('aks.gender_list.' . $this->value, [], $local);
    }
}
