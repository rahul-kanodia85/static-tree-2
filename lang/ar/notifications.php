<?php

use App\Enums\NotificationType;

return [
    NotificationType::ACCEPT_MEMBER->value => ["title" => "طلب تسجبل حساب", "message" => "لقد تم قبول الحساب الخاص بك"],
    NotificationType::REJECT_MEMBER->value => ["title" => "طلب تسجيل حساب", "message" => "لقد تم رفض الحساب الخاص بك"],
    NotificationType::ACTIVE_MEMBER->value => ["title" => "تفعيل حساب", "message" => "لقد تم تفعيل الحساب الخاص بك"],
    NotificationType::INACTIVE_MEMBER->value => ["title" => "تفعيل حساب", "message" => "لقد تم الغاء تفعيل الحساب الخاص بك"],

    NotificationType::ACCEPT_AID->value => ["title" => "طلب مساعدة", "message" => "لقد تم قبول طلب المساعدة الخاص بك"],
    NotificationType::REJECT_AID->value => ["title" => "طلب مساعدة", "message" => "لقد تم رفض طلب المساعدة الخاص بك"],

    NotificationType::ACCEPT_DEATH_CASE->value => ["title" => "طلب اضافة وفاة", "message" => "لقد تم قبول طلب اضافة وفاة الخاص بك"],
    NotificationType::REJECT_DEATH_CASE->value => ["title" => "طلب اضافة وفاة", "message" => "لقد تم رفض طلب اضافة وفاة الخاص بك"],

    NotificationType::ACCEPT_NEW_BORN->value => ["title" => "طلب اضافة مولود", "message" => "لقد تم قبول طلب اضافة المولود الخاص بك"],
    NotificationType::REJECT_NEW_BORN->value => ["title" => "طلب اضافة مولود", "message" => "لقد تم رفض طلب اضافة المولود الخاص بك"],

    NotificationType::ACCEPT_WIFE->value => ["title" => "طلب اضافة زوجة", "message" => "لقد تم قبول طلب اضافة الزوجة الخاص بك"],
    NotificationType::REJECT_WIFE->value => ["title" => "طلب اضافة زوجة", "message" => "لقد تم رفض طلب اضافة الزوجة الخاص بك"],

    NotificationType::ACCEPT_CHILD->value => ["title" => "طلب اضافة (ابن/ابنة)", "message" => "لقد تم قبول طلب اضافة (ابن/ابنة) الخاص بك"],
    NotificationType::REJECT_CHILD->value => ["title" => "طلب اضافة (ابن/ابنة)", "message" => "لقد تم رفض طلب اضافة (ابن/ابنة) الخاص بك"],

    NotificationType::ACCEPT_CHILD_WIFE->value => ["title" => "طلب اضافة زوجة ابن", "message" => "لقد تم قبول طلب اضافة زوجة الابن الخاص بك"],
    NotificationType::REJECT_CHILD_WIFE->value => ["title" => "طلب اضافة زوجة ابن", "message" => "لقد تم رفض طلب اضافة زوجة الابن الخاص بك"],

    NotificationType::ACCEPT_CHILD_HUSBAND->value => ["title" => "طلب اضافة زوج ابنة", "message" => "لقد تم قبول طلب اضافة زوج الابنة الخاص بك"],
    NotificationType::REJECT_CHILD_HUSBAND->value => ["title" => "طلب اضافة زوج ابنة", "message" => "لقد تم رفض طلب اضافة ززوج الابنة الخاص بك"],

    NotificationType::ACCEPT_REQUESTED_SERVICE->value => ["title" => "طلب اضافة خدمة مطلوبة", "message" => "لقد تم قبول طلب اضافة الخدمة المطلوبة الخاص بك"],
    NotificationType::REJECT_REQUESTED_SERVICE->value => ["title" => "طلب اضافة خدمة مطلوبة", "message" => "لقد تم رفض طلب اضافة الخدمة المطلوبة الخاص بك"],
    NotificationType::ACCEPT_OFFERED_SERVICE->value => ["title" => "طلب اضافة خدمة معروضة", "message" => "لقد تم قبول طلب اضافة الخدمة المعروضة الخاص بك"],
    NotificationType::REJECT_OFFERED_SERVICE->value => ["title" => "طلب اضافة خدمة معروضة", "message" => "لقد تم رفض طلب اضافة الخدمة المعروضة الخاص بك"],
];
