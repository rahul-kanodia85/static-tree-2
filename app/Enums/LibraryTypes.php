<?php

namespace App\Enums;

enum LibraryTypes: string
{
    case IMAGES = "images";
    case VIDEOS = "videos";
    case DOCUMENTS = "documents";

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
        return trans('aks.library_types.' . $this->value, [], $local);
    }
}
