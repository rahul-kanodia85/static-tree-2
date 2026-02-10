<?php

namespace App\Enums;

enum RelationTypes: int
{
    case SON = 1;
    case DAUGHTER = 2;
    case BROTHER = 3;
    case SISTER = 4;
    case SON_OF_BROTHER = 5;
    case SON_OF_SISTER = 6;
    case DAUGHTER_OF_BROTHER = 7;
    case DAUGHTER_OF_SISTER = 8;
    case GRANDSON = 9;
    case GRAND_DAUGHTER = 10;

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
        return trans('aks.relations_types_list.' . $this->value, [], $local);
    }
}
