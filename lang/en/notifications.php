<?php

use App\Enums\NotificationType;

return [
    NotificationType::ACCEPT_MEMBER->value => ["title" => "Account register", "message" => "Your account is accepted"],
    NotificationType::REJECT_MEMBER->value => ["title" => "Account register", "message" => "Your account is rejected"],
    NotificationType::ACTIVE_MEMBER->value => ["title" => "Account Activation", "message" => "Your account is activated"],
    NotificationType::INACTIVE_MEMBER->value => ["title" => "Account Activation", "message" => "Your account is un activated"],

    NotificationType::ACCEPT_AID->value => ["title" => "Aid request", "message" => "Your Aid request is accepted"],
    NotificationType::REJECT_AID->value => ["title" => "Aid request", "message" => "Your Aid request is rejected"],

    NotificationType::ACCEPT_DEATH_CASE->value => ["title" => "Death case request", "message" => "Your Death case  request is accepted"],
    NotificationType::REJECT_DEATH_CASE->value => ["title" => "Death case request", "message" => "Your Death case  request is rejected"],

    NotificationType::ACCEPT_NEW_BORN->value => ["title" => "new born request", "message" => "Your new born  request is accepted"],
    NotificationType::REJECT_NEW_BORN->value => ["title" => "new born request", "message" => "Your new born  request is rejected"],

    NotificationType::ACCEPT_WIFE->value => ["title" => "wife request", "message" => "Your wife request is accepted"],
    NotificationType::REJECT_WIFE->value => ["title" => "wife request", "message" => "Your wife request is rejected"],

    NotificationType::ACCEPT_CHILD->value => ["title" => "Child request", "message" => "Your child (boy/girl) request is accepted"],
    NotificationType::REJECT_CHILD->value => ["title" => "Child request", "message" => "Your child (boy/girl) request is rejected"],

    NotificationType::ACCEPT_CHILD_WIFE->value => ["title" => "Child wife request", "message" => "Your child wife request is accepted"],
    NotificationType::REJECT_CHILD_WIFE->value => ["title" => "Child wife request", "message" => "Your child wife request is rejected"],

    NotificationType::ACCEPT_CHILD_HUSBAND->value => ["title" => "Child husband request", "message" => "Your child husband request is accepted"],
    NotificationType::REJECT_CHILD_HUSBAND->value => ["title" => "Child husband request", "message" => "Your child husband request is rejected"],

    NotificationType::ACCEPT_REQUESTED_SERVICE->value => ["title" => "requested service request", "message" => "Your requested service request is accepted"],
    NotificationType::REJECT_REQUESTED_SERVICE->value => ["title" => "requested service request", "message" => "Your requested service request is rejected"],
    NotificationType::ACCEPT_OFFERED_SERVICE->value => ["title" => "offered service request", "message" => "Your offered service request is accepted"],
    NotificationType::REJECT_OFFERED_SERVICE->value => ["title" => "offered service request ", "message" => "Your offered service request is rejected"],
];
