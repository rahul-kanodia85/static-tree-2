<?php

namespace App\Enums;

enum OrderStatusEnum: string
{
    case PENDING = "pending";
    case OUT_FOR_DELIVERY = "out_for_delivery";
    case PREPARING = "preparing";
    case DELIVERING = "delivering";
    case FINISHED = "finished";
    case CANCELLED = "cancelled";

    /**
     * @return array
     */
    public static function list(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get current statuses (pending, out_for_delivery, preparing, delivering)
     *
     * @return array
     */
    public static function currentStatuses(): array
    {
        return [
            self::PENDING->value,
            self::OUT_FOR_DELIVERY->value,
            self::PREPARING->value,
            self::DELIVERING->value,
        ];
    }

    /**
     * Get finished statuses (finished, cancelled)
     *
     * @return array
     */
    public static function finishedStatuses(): array
    {
        return [
            self::FINISHED->value,
            self::CANCELLED->value,
        ];
    }
}

