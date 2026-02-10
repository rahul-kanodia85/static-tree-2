<?php

namespace App\Enums;

enum LiveStreamingTypes: int
{
    case YOUTUBE = 1;
    case X = 2;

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
        return trans('aks.live_streaming_type_values.' . $this->value, [], $local);
    }
}
