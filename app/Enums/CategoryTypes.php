<?php

namespace App\Enums;

enum CategoryTypes: string
{
    case AID = "aid";
    case NEWS = "news";
    case REQUESTED_SERVICE = "requested_service";
    case OFFERED_SERVICE = "offered_service";
    case SERVICE_INSTITUTION = "service_institution";
    case CONTACT_TYPES = "contact_types";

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
        return trans('aks.category_types_list.' . $this->value, [], $local);
    }
}
