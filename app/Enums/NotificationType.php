<?php

namespace App\Enums;

enum NotificationType: string
{
    case ACTIVE_MEMBER = "active_member";
    case INACTIVE_MEMBER = "inactive_member";

    case ACCEPT_MEMBER = "accept_member";
    case REJECT_MEMBER = "reject_member";

    case ACCEPT_AID = "accept_aid";
    case REJECT_AID = "reject_aid";

    case ACCEPT_DEATH_CASE = "accept_death_case";
    case REJECT_DEATH_CASE = "reject_death_case";

    case ACCEPT_NEW_BORN = "accept_new_born";
    case REJECT_NEW_BORN = "reject_new_born";

    case ACCEPT_WIFE = "accept_wife";
    case REJECT_WIFE = "reject_wife";

    case ACCEPT_CHILD = "accept_child";
    case REJECT_CHILD = "reject_child";

    case ACCEPT_CHILD_WIFE = "accept_child_wife";
    case REJECT_CHILD_WIFE = "reject_child_wife";

    case ACCEPT_CHILD_HUSBAND = "accept_child_husband";
    case REJECT_CHILD_HUSBAND = "reject_child_husband";

    case ACCEPT_OFFERED_SERVICE = "accept_offered_service";
    case REJECT_OFFERED_SERVICE = "reject_offered_service";

    case ACCEPT_REQUESTED_SERVICE = "accept_requested_service";
    case REJECT_REQUESTED_SERVICE = "reject_requested_service";

    /**
     * @return array
     */
    public static function list()
    {
        return array_column(self::cases(), 'value');
    }
}
