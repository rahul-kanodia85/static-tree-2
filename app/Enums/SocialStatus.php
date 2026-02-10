<?php

namespace App\Enums;

enum SocialStatus: int
{
    case SINGLE = 1;
    case MARRIED = 2;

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
        return trans('aks.social_status_list.' . $this->value, [], $local);
    }
}
