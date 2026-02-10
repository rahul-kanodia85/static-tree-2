<?php

namespace App\Enums;

enum ServiceIntroducersTypes: int
{
    case COMPANY = 1;
    case INSTITUTION = 2;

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
        return trans('aks.service_introducer_list.' . $this->value, [], $local);
    }
}
