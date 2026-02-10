<?php

use App\Enums\AidAttachmentTitles;
use App\Enums\CategoryTypes;
use App\Enums\LibraryTypes;
use App\Enums\MemberGender;
use App\Enums\HouseStatus;
use App\Enums\LiveStreamingTypes;
use App\Enums\MaritalStatus;
use App\Enums\MemberRequestTypes;
use App\Enums\RelationTypes;
use App\Enums\ServiceIntroducersTypes;
use App\Enums\SocialStatus;
use App\Enums\Status;

return [
    'child_husband' => 'زوج الإبنة',
    'child_husbands' => 'أزواج البنات',
    'child_wife' => 'زوجة الإبن',
    'child_wives' => 'زوجات الأبناء',
    'social_status_list' => [
        SocialStatus::MARRIED->value => "متزوج",
        SocialStatus::SINGLE->value => "اعزب",
    ],
    'house_status_list' => [
        HouseStatus::OWN->value => "ملك",
        HouseStatus::RENT->value => "ايجار",
    ],
    'status_list' => [
        Status::PENDING->value => 'جاري النظر',
        Status::ACCEPTED->value => 'تم القبول',
        Status::REJECTED->value => 'تم الرفض',
    ],
    'activation_status_list' => [
        Status::ACCEPTED->value => 'نشط',
        Status::REJECTED->value => 'غير نشط',
    ],
    'gender_list' => [
        MemberGender::MALE->value => 'ولد',
        MemberGender::FEMALE->value => 'بنت',
    ],
    'marital_status' => [
        MemberGender::MALE->value => [
            MaritalStatus::MARRIED->value => "متزوج",
            MaritalStatus::WIDOW->value => "ارمل",
            MaritalStatus::DEAD->value => "متوفى",
            MaritalStatus::DIVORCED->value => "مطلق",
            MaritalStatus::SINGLE->value => "اعزب",
        ],
        MemberGender::FEMALE->value => [
            MaritalStatus::MARRIED->value => "متزوجة",
            MaritalStatus::WIDOW->value => "ارملة",
            MaritalStatus::DEAD->value => "متوفية",
            MaritalStatus::DIVORCED->value => "مطلقة",
            MaritalStatus::SINGLE->value => "عزباء",
        ],
    ],
    'member_request_types' => [
        MemberRequestTypes::CHILD->value => "طلب اضافة ابن",
        MemberRequestTypes::BOY_CHILD->value => "طلب اضافة ابن",
        MemberRequestTypes::GIRL_CHILD->value => "طلب اضافة ابنة",
        MemberRequestTypes::CHILD_HUSBAND->value => "طلب اضافة زوج ابنة",
        MemberRequestTypes::CHILD_WIFE->value => "طلب اضافة زوجة ابن",
        MemberRequestTypes::WIVES->value => "طلب اضافة زوجة",
        MemberRequestTypes::BORN->value => "طلب اضافة مولود",
        MemberRequestTypes::DEATHS->value => "طلب اضافة وفاة",
    ],
    'aid_attachment_titles' => [
        AidAttachmentTitles::BILLS->value => "الفواتير",
        AidAttachmentTitles::DEFINITION_OF_BENEFICIARY_STATUS->value => "تعريف بحالة المستفيد",
        AidAttachmentTitles::FAMILY_BOOK->value => "دفتر العائلة",
        AidAttachmentTitles::MARRIAGE_CONTRACT->value => "عقد النكاح",
        AidAttachmentTitles::Monthly_deduction_contract->value => "عقد استقطاع شهرى",
        AidAttachmentTitles::NATIONAL_ID->value => "الهوية الوطنية",
        AidAttachmentTitles::RENT_CONTRACT->value => "عقد الايجار",
        AidAttachmentTitles::SALARY->value => "تعريف بالراتب",
    ],
    'service_introducer_list' => [
        ServiceIntroducersTypes::COMPANY->value => "شركة",
        ServiceIntroducersTypes::INSTITUTION->value => "أفراد",
    ],
    'category_types_list' => [
        CategoryTypes::AID->value => "طلبات المساعدة",
        CategoryTypes::NEWS->value => "الاخبار",
        CategoryTypes::OFFERED_SERVICE->value => "الخدمات المعروضة",
        CategoryTypes::REQUESTED_SERVICE->value => "الخدمات المطلوبة",
        CategoryTypes::SERVICE_INSTITUTION->value => "مؤساسات/شركات وأفراد",
        CategoryTypes::CONTACT_TYPES->value => "انواع الاتصال",
    ],
    'relations_types_list' => [
        RelationTypes::BROTHER->value => "أخ",
        RelationTypes::DAUGHTER->value => "ابنة",
        RelationTypes::SISTER->value => "أخت",
        RelationTypes::SON->value => "ابن",
        RelationTypes::SON_OF_BROTHER->value => "ابن الاخ",
        RelationTypes::SON_OF_SISTER->value => "ابن اخت",
        RelationTypes::DAUGHTER_OF_BROTHER->value => "بنت اخ",
        RelationTypes::DAUGHTER_OF_SISTER->value => "بنت الاخت",
        RelationTypes::GRANDSON->value => "حفيد",
        RelationTypes::GRAND_DAUGHTER->value => "حفيدة"
    ],
    "live_streaming" => "بث مباشر (كود ضمنى) ",
    "live_streaming_type" => "نوع البث المباشر",
    "live_streaming_type_values" => [
        LiveStreamingTypes::X->value => "تويتر",
        LiveStreamingTypes::YOUTUBE->value => "يوتيوب"
    ],

    'marital_status_text' => 'الحالة الاجتماعية',

    // Direct Status translations for toLabel method
    Status::REJECTED->value => "تم الرفض",
    Status::ACCEPTED->value => "تم القبول",
    Status::PENDING->value => "جاري النظر",

    // Service Types translations for toLabel method
    1 => "معروضة",
    2 => "مطلوبة",

    'library_types' => [
        LibraryTypes::IMAGES->value => "الصور",
        LibraryTypes::VIDEOS->value => "الفيديوهات",
        LibraryTypes::DOCUMENTS->value => "الوثائق",
    ],

    // Social Media
    'social_media' => 'وسائل التواصل الاجتماعي',

    // City
    'city' => 'المدينة',
    'cities' => 'المدن',

    // Generation
    'generation' => 'الجيل',
    'generations' => 'الأجيال',

    // Library
    'library' => 'المكتبة',
    'libraries' => 'المكتبات',
    'library_information' => 'معلومات المكتبة',
    'library_type' => 'نوع المكتبة',

    // Album
    'album' => 'الألبوم',
    'albums' => 'الألبومات',
    'album_information' => 'معلومات الألبوم',
    'date' => 'التاريخ',
    'description' => 'الوصف',
    'is_pined' => 'مثبت',
    'album_comments' => 'تعليقات الألبوم',
    'album_comment' => 'تعليق الألبوم',

    // Messages
    'message' => 'رسالة',
    'messages' => 'رسائل',
    'message_status' => [
        'pending' => 'قيد الانتظار',
        'in_progress' => 'قيد المعالجة',
        'completed' => 'مكتمل',
        'rejected' => 'مرفوض',
    ],

    // Aid Category
    'aid_category' => 'فئة المساعدة',
    'aid_categories' => 'فئات المساعدة',

    // Contact Type Category
    'contact_type_category' => 'فئة نوع الاتصال',
    'contact_type_categories' => 'فئات أنواع الاتصال',

    // Donation Type Category
    'donation_type' => 'نوع التبرع',
    'donation_types' => 'أنواع التبرعات',
    'donation' => 'تبرع',
    'subscription' => 'اشتراك',
    'donation_share_price' => 'سعر سهم التبرع',
    'donation_monthly_price' => 'سعر الشهر الواحد',
    'please_provide_either_shares_or_fixed_amount' => 'يرجى إدخال إما عدد الأسهم أو المبلغ الثابت، وليس كلاهما.',
    'subscribers_required_for_subscription' => 'المشتركين مطلوبون لتبرعات نوع الاشتراك.',
    'donation_feature_not_enabled' => 'ميزة التبرع غير مفعلة.',
    'failed_to_create_donation' => 'فشل إنشاء التبرع.',
    'failed_to_create_product' => 'فشل إنشاء المنتج.',
    'failed_to_update_product' => 'فشل تحديث المنتج.',
    'number_of_shares' => 'عدد الأسهم',
    'number_of_months' => 'عدد الأشهر',
    'number_of_months_required_for_subscription' => 'عدد الأشهر مطلوب لتبرعات نوع الاشتراك.',
    'fixed_amount' => 'المبلغ الثابت',
    'total_amount' => 'المبلغ الإجمالي',
    'subscribers' => 'المشتركين',
    'notes' => 'ملاحظات',
    'donations' => 'التبرعات',
    'riyal' => 'ريال',
    'payment_receipt' => 'إيصال الدفع',
    'attach_payment_receipt_image' => 'إرفاق صورة إيصال الدفع',
    'view_receipt' => 'عرض الإيصال',

    // Product Types
    'product_type' => 'نوع المنتج',
    'product_types' => 'أنواع المنتجات',

    // Products
    'product' => 'منتج',
    'products' => 'المنتجات',
    'price' => 'السعر',
    'add_image' => 'إضافة صورة',

    // Orders
    'order' => 'طلب',
    'orders' => 'الطلبات',
    'delivery_address' => 'عنوان التوصيل',
    'quantity' => 'الكمية',
    'lat' => 'خط العرض',
    'long' => 'خط الطول',
    'store_management' => 'إدارة المتجر',
    'order_status' => [
        'pending' => 'قيد الانتظار',
        'preparing' => 'قيد التحضير',
        'out_for_delivery' => 'خرج للتوصيل',
        'delivering' => 'قيد التوصيل',
        'finished' => 'منتهي',
        'cancelled' => 'ملغي',
    ],

    // News Category
    'news_category' => 'فئة الأخبار',
    'news_categories' => 'فئات الأخبار',

    // Offered Service Category
    'offered_service_category' => 'فئة الخدمة المعروضة',
    'offered_service_categories' => 'فئات الخدمات المعروضة',

    // Requested Service Category
    'requested_service_category' => 'فئة الخدمة المطلوبة',
    'requested_service_categories' => 'فئات الخدمات المطلوبة',

    // Service Institution Category
    'service_institution_category' => 'فئة مؤسسة الخدمة',
    'service_institution_categories' => 'فئات مؤسسات الخدمة',

    // Services
    'services' => 'الخدمات',
    'service' => 'خدمة',
    'offered_service' => 'خدمة معروضة',
    'offered_services' => 'الخدمات المعروضة',
    'requested_service' => 'خدمة مطلوبة',
    'requested_services' => 'الخدمات المطلوبة',
    'service_information' => 'معلومات الخدمة',
    'change_status' => 'تغيير الحالة',
    'list_service_beneficiaries' => 'قائمة المستفيدين من الخدمة',

    // Coupon Category
    'coupon_category' => 'فئة الكوبون',
    'coupon_categories' => 'فئات الكوبونات',
    'coupon_category_information' => 'معلومات فئة الكوبون',

    // Coupon
    'coupon' => 'كوبون',
    'coupons' => 'كوبونات',
    'coupon_information' => 'معلومات الكوبون',
    'code' => 'الرمز',
    'start_date' => 'تاريخ البدء',
    'end_date' => 'تاريخ الانتهاء',
    'using_count' => 'حد الاستخدام',
    'applied_for_all' => 'مطبق للجميع',
    'discount_percentage' => 'نسبة الخصم',
    'family_members' => 'أفراد العائلة',
    'number_of_uses' => 'عدد الاستخدامات',

    // Store
    'store' => 'متجر',
    'stores' => 'المتاجر',
    'store_information' => 'معلومات المتجر',
    'user_information' => 'معلومات المستخدم',
    'family_store' => 'متجر العائلة',
    'address' => 'العنوان',

    // AidResource.php translations
    'basic_information' => 'المعلومات الأساسية',
    'name' => 'الاسم',
    'phone' => 'رقم الهاتف',
    'national_id' => 'الهوية الوطنية',
    'age' => 'العمر',
    'member' => 'العضو',
    'members' => 'الأعضاء',
    'aid_type' => 'نوع المساعدة',
    'housing_information' => 'معلومات السكن',
    'house_status' => 'حالة السكن',
    'rent_value' => 'قيمة الإيجار',
    'family_information' => 'معلومات العائلة',
    'social_status' => 'الحالة الاجتماعية',
    'number_of_boys' => 'عدد الأولاد',
    'number_of_girls' => 'عدد البنات',
    'is_father_alive' => 'هل الأب على قيد الحياة',
    'is_mother_alive' => 'هل الأم على قيد الحياة',
    'employment_and_insurance' => 'العمل والتأمين',
    'is_employed' => 'هل يعمل',
    'has_insurance' => 'هل لديه تأمين',
    'insurance_value' => 'قيمة التأمين',
    'has_citizen_account' => 'هل لديه حساب مواطن',
    'citizen_account_value' => 'قيمة حساب المواطن',
    'reason_and_status' => 'السبب والحالة',
    'reason' => 'السبب',
    'status' => 'الحالة',
    'member_name' => 'اسم العضو',
    'change_status' => 'تغيير الحالة',

    // ChildHusbandResource.php translations
    'member_management' => 'إدارة الأعضاء',
    'child_husband_information' => 'معلومات زوج الابنة',
    'husband' => 'الزوج',
    'child' => 'الابن/الابنة',
    'children' => 'الابناء',

    // CategoryResource.php translations
    'categories' => 'الفئات',
    'name_en' => 'الاسم (إنجليزي)',
    'name_ar' => 'الاسم (عربي)',
    'icon' => 'الأيقونة',
    'account_number' => 'رقم الحساب',
    'bank_account' => 'حساب بنكي',
    'bank_accounts' => 'الحسابات البنكية',

    // ChildWifeResource.php translations
    'child_wife_information' => 'معلومات زوجة الابن',
    'wife' => 'الزوجة',

    // ChildResource.php translations
    'child_information' => 'معلومات الطفل',
    'birth_date' => 'تاريخ الميلاد',
    'birth_year' => 'سنة الميلاد',
    'person_code' => 'رمز الشخص داخل العائلة',
    'gender' => 'الجنس',
    'parent' => 'الوالد',
    'partner' => 'الشريك',

    // CityResource.php translations
    'settings' => 'الإعدادات',
    'city_information' => 'معلومات المدينة',
    'is_active' => 'هل نشط؟',
    'active' => 'نشط',

    // FamilyPositionResource.php translations
    'family_position' => 'المركز العائلي',
    'family_positions' => 'المراكز العائلية',

    // DeathCaseResource.php translations
    'death_case' => 'حالة وفاة',
    'death_cases' => 'حالات الوفاة',
    'death_case_information' => 'معلومات حالة الوفاة',
    'death_date' => 'تاريخ الوفاة',
    'burial_location' => 'موقع الدفن',
    'location' => 'الموقع',
    'latitude' => 'خط العرض',
    'longitude' => 'خط الطول',

    // GenerationResource.php translations
    'generation_information' => 'معلومات الجيل',
    'color' => 'اللون',

    // NewsResource.php translations
    'news' => 'الأخبار',

    // SocialMediaResource.php translations
    'social_media_information' => 'معلومات وسائل التواصل الاجتماعي',
    'url' => 'الرابط',

    // WifeResource.php translations
    'wife' => 'الزوجة',
    'wives' => 'الزوجات',
    'wife_information' => 'معلومات الزوجة',
    'full_name' => 'الاسم الكامل',
    'family_name' => 'اسم العائلة',
    'wife_member' => 'عضو الزوجة',
    'marriage_date' => 'تاريخ الزواج',

    // VolunteerJobResource.php translations
    'volunteer_job' => 'وظيفة تطوعية',
    'volunteer_jobs' => 'وظائف تطوعية',
    'job_steps' => 'خطوات الوظيفة',
    'steps' => 'خطوات',
    'step_title_en' => 'عنوان الخطوة (إنجليزي)',
    'step_title_ar' => 'عنوان الخطوة (عربي)',
    'add_step' => 'إضافة خطوة',
    'address_en' => 'العنوان (إنجليزي)',
    'address_ar' => 'العنوان (عربي)',
    'phone_number' => 'رقم الهاتف',
    'google_map_link' => 'رابط خرائط جوجل',
    'map_link' => 'رابط الخريطة',
    'free' => 'مجاني',
    'free_jobs' => 'وظائف مجانية',
    'paid_jobs' => 'وظائف مدفوعة',
    'view_volunteers' => 'عرض المتطوعين',
    'image' => 'الصورة',
    'attachments' => 'المرفقات',

    'basic_information' => 'المعلومات الأساسية',
    'title_en' => 'العنوان (إنجليزي)',
    'title_ar' => 'العنوان (عربي)',
    'description_en' => 'الوصف (إنجليزي)',
    'description_ar' => 'الوصف (عربي)',
    'baby_name_en' => 'اسم المولود (إنجليزي)',
    'baby_name_ar' => 'اسم المولود (عربي)',
    'deceased_name_en' => 'اسم المتوفى (إنجليزي)',
    'deceased_name_ar' => 'اسم المتوفى (عربي)',
    'bride_name_en' => 'اسم العروس (إنجليزي)',
    'bride_name_ar' => 'اسم العروس (عربي)',
    'first_text_en' => 'النص الأول (إنجليزي)',
    'first_text_ar' => 'النص الأول (عربي)',
    'father_name_en' => 'اسم الأب (إنجليزي)',
    'father_name_ar' => 'اسم الأب (عربي)',
    'groom_name_en' => 'اسم العريس (إنجليزي)',
    'groom_name_ar' => 'اسم العريس (عربي)',
    'second_text_en' => 'النص الثاني (إنجليزي)',
    'second_text_ar' => 'النص الثاني (عربي)',
    'release_date' => 'تاريخ النشر',
    'media' => 'الوسائط',
    'thumbnail' => 'الصورة المصغرة',
    'burial_site' => 'موقع الدفن',
    'search_location' => 'بحث عن موقع',
    'enter_address_to_search' => 'أدخل العنوان للبحث',
    'wedding_images' => 'صور الزفاف',
    'images' => 'الصور',
    'title' => 'العنوان',

    // NewbornResource.php translations
    'newborn' => 'مولود',
    'newborns' => 'المواليد',
    'newborn_information' => 'معلومات المولود',
    'father_name' => 'اسم الأب',
    'mother_name' => 'اسم الأم',
    'relation' => 'العلاقة',
    'branch' => 'الفرع',
    'host_branch' => 'الفرع المضيف',
    'contact_phone' => 'هاتف الاتصال',
    'created_at' => 'تاريخ الإنشاء',
    'updated_at' => 'تاريخ التحديث',

    // AidResource.php translations
    'aid' => 'مساعدة',
    'aids' => 'المساعدات',

    // CommentResource.php translations
    'comment' => 'تعليق',
    'comments' => 'التعليقات',
    'type' => 'النوع',
    'model' => 'النموذج',
    'comment_types' => [
        'App\\Models\\News' => 'الأخبار',
        'App\\Models\\Album' => 'الألبوم',
    ],

    // MemberResource.php translations
    'email' => 'البريد الإلكتروني',
    'id_number' => 'رقم الهوية',
    'job' => 'الوظيفة',
    'linkedin' => 'لينكد إن',
    'is_notable' => 'شخصية بارزة',
    'hide_phone_number' => 'إخفاء رقم الهاتف',
    'courses' => 'الدورات',
    'social_media_links' => 'روابط وسائل التواصل الاجتماعي',
    'platform' => 'المنصة',
    'username' => 'اسم المستخدم',
    'password' => 'كلمة المرور',
    'password_confirmation' => 'تأكيد كلمة المرور',
    'views' => 'المشاهدات',

    // MessageResource.php translations
    'message_information' => 'معلومات الرسالة',
    'existing_comments' => 'التعليقات الموجودة',
    'date' => 'التاريخ',
    'by' => 'بواسطة',
    'add_comment' => 'إضافة تعليق',

    // MembersStatsWidget.php translations
    'total_members' => 'إجمالي الأعضاء',
    'all_registered_members' => 'جميع الأعضاء المسجلين',
    'active_members' => 'الأعضاء النشطين',
    'members_with_accepted_status' => 'الأعضاء بحالة مقبولة',
    'inactive_members' => 'الأعضاء غير النشطين',
    'members_with_rejected_status' => 'الأعضاء بحالة مرفوضة',
    'new_members' => 'الأعضاء الجدد',
    'members_with_pending_status' => 'الأعضاء بحالة قيد الانتظار',

    // OtherStatsWidget.php translations
    'total_registered_newborns' => 'إجمالي المواليد المسجلين',
    'total_registered_death_cases' => 'إجمالي حالات الوفاة المسجلة',
    'total_registered_aids' => 'إجمالي المساعدات المسجلة',
    'total_messages' => 'إجمالي الرسائل',

    'name_institution_company_individuals' => 'اسم(مؤسسة-شركة/أفراد)',
    'service_introducer' => 'مقدم الخدمة',
    'whatsapp' => 'واتساب',
    'service_type' => 'نوع الخدمة',
    'beneficiary_id' => 'معرف المستفيد',
    'service_name' => 'اسم الخدمة',
    'member_name' => 'اسم العضو',
    'member_phone' => 'هاتف العضو',
    'member_email' => 'بريد العضو الإلكتروني',
    'is_mail_sent' => 'تم إرسال البريد',
    'yes' => 'نعم',
    'no' => 'لا',
    'send_mail' => 'إرسال بريد',
    'email' => 'البريد الإلكتروني',
    'mail_sent_success' => 'تم إرسال البريد بنجاح!',
    'origin__en' => 'الأصل (إنجليزي)',
    'origin__ar' => 'الأصل (عربي)',
    'about_us__en' => 'من نحن (إنجليزي)',
    'about_us__ar' => 'من نحن (عربي)',
    'contact_email' => 'البريد الإلكتروني للتواصل',
    'meeting_title_en' => 'عنوان الاجتماع (إنجليزي)',
    'meeting_title_ar' => 'عنوان الاجتماع (عربي)',
    'meeting_date' => 'تاريخ الاجتماع',
    'meeting_link' => 'رابط الاجتماع',
    'generation_guide__en' => 'دليل الأجيال (إنجليزي)',
    'generation_guide__ar' => 'دليل الأجيال (عربي)',
    'whatsapp_phone' => 'هاتف واتساب',
    'show_meeting' => 'عرض الاجتماع',
    'facebook_link' => 'رابط فيسبوك',
    'x_link' => 'رابط إكس',
    'instagram_link' => 'رابط إنستغرام',
    'snapchat_link' => 'رابط سناب شات',
    'volunteer_mail' => 'بريد المتطوع',
    'beneficiary_mail' => 'بريد المستفيد',
    'store_link' => 'رابط المتجر',
    'original_image' => 'الصورة الأصلية',
    'family_logo' => 'شعار العائلة',
    'family_tree' => 'شجرة العائلة',

    // Navigation Groups
    'aid_management' => 'إدارة المساعدات',
    'comments_management' => 'إدارة التعليقات',
    'coupons' => 'الكوبونات',
    'family_management' => 'إدارة العائلة',
    'communication' => 'التواصل',
    'news_management' => 'إدارة الأخبار',
    'services' => 'الخدمات',
    'volunteer_management' => 'إدارة المتطوعين',

    'live_settings' => 'إعدادات البث المباشر',
    'edit_live_settings' => 'تحديث إعدادات البث المباشر',
    'main_settings' => 'الإعدادات الرئيسية',
    'edit_main_settings' => 'تحديث الإعدادات الرئيسية',
    'store_settings' => 'إعدادات المتجر',
    'edit_store_settings' => 'تحديث إعدادات المتجر',
    'shajara_images' => 'صور الشجرة',
    'edit_shajara_images' => 'تحديث صور الشجرة',
    'id' => 'الرقم التعريفي',
    'category' => 'الفئة',
    'avatar' => 'الصورة',
    'country_code' => 'مفتاح الدولة',
    'about' => 'عن العضو',
    'cost' => 'التكلفة',
    'viewed' => 'تم المشاهدة',
    'mail_sent' => 'تم إرسال البريد',
    'mark_as_viewed' => 'تم المشاهدة',
    'mark_as_not_viewed' => 'لم يتم المشاهدة',
    'not_viewed' => 'لم يتم المشاهدة',
    'not_mail_sent' => 'لم يتم إرسال البريد',
    'Volunteers for' => 'المتطوعين ل ',
    'no_volunteers' => 'لا يوجد متطوعون',
    'no_beneficiaries' => 'لا يوجد مستفيدين',
    'save' => 'حفظ',
    'Failed to update settings' => 'فشل في تحديث الإعدادات',
    'Settings updated successfully' => 'تم تحديث الإعدادات بنجاح',
    'branches' => 'الفروع',
    'branch_information' => 'معلومات الفرع',
    'ancestor' => 'السلف',
    'tree' => 'المشجرة (الهيكلية)',
    'orphan_records' => 'السجلات الغير معرفه',
    'import_data' => 'استيراد البيانات',
    'download_sample' => 'تحميل نموذج',
    'view_structural_tree' => 'عرض المشجرة الهيكلية',
    'view_static_tree' => 'عرض المشجرة',

    // ImportTree.php translations
    'import_family_tree_data' => 'استيراد بيانات شجرة العائلة',
    'upload_excel_description' => 'قم بتحميل ملف إكسل لاستيراد بيانات شجرة العائلة.',
    'excel_file' => 'ملف إكسل',
    'tree_type' => 'نوع الشجرة',
    'structural' => 'هيكلي',
    'static' => 'ثابت',
    'import_successful' => 'تم الاستيراد بنجاح',
    'import_failed' => 'فشل الاستيراد',
    'import_error_message' => 'حدث خطأ أثناء عملية الاستيراد. يرجى التحقق من السجلات لمزيد من المعلومات.',
    'import_tree' => 'استيراد المشجرة (الهيكلية)',
    'import_static_tree' => 'استيراد المشجرة',
    'importing' => 'جاري الاستيراد',
    'male' => 'ذكر',
    'female' => 'انثي',
    'deceased' => 'متوفي',
    'alive' => 'حي',
    'tree_path' => 'رمز الشجرة',
    'remove_all_records' => 'حذف جميع السجلات',
    'remove_all_records_confirmation' => 'هل أنت متأكد أنك تريد حذف جميع السجلات؟ لا يمكن التراجع عن هذا الإجراء.',
    'yes_remove_all' => 'نعم، حذف الكل',
    'all_records_removed' => 'تم حذف جميع السجلات',
    'successfully_removed_records' => 'تم حذف :count سجل بنجاح.',
    'branch_delete_warning' => 'تحذير: سيؤدي حذف هذا الفرع إلى حذف جميع السجلات المرتبطة به من الأعضاء والمواليد وشجرة العائلة والشجرة الهيكلية وحالات الوفاة والمشتركين.',
    'branch_delete_confirmation' => 'هل أنت متأكد أنك تريد حذف هذا الفرع وجميع السجلات المرتبطة به؟',
    'yes_delete_branch' => 'نعم، حذف الفرع',
    'generation_delete_warning' => 'تحذير: سيؤدي حذف هذا الجيل إلى حذف جميع السجلات المرتبطة به بداخل الشجرة الهيكلية وشجرة العائلة.',
    'generation_delete_confirmation' => 'هل أنت متأكد أنك تريد حذف هذا الجيل وجميع السجلات المرتبطة به؟',
    'yes_delete_generation' => 'نعم، حذف الجيل'
];
