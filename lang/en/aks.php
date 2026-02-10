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
    'child_husband' => 'Child Husband',
    'child_husbands' => 'Child Husbands',
    'child_wife' => 'Child Wife',
    'child_wives' => 'Child Wives',
    'social_status_list' => [
        SocialStatus::MARRIED->value => "Married",
        SocialStatus::SINGLE->value => "Singel",
    ],
    'activation_status_list' => [
        Status::ACCEPTED->value => 'Active',
        Status::REJECTED->value => 'Un active',
    ],
    'house_status_list' => [
        HouseStatus::OWN->value => "Own",
        HouseStatus::RENT->value => "Rent",
    ],
    'status_list' => [
        Status::PENDING->value => "Pending",
        Status::ACCEPTED->value => "Accepted",
        Status::REJECTED->value => "Rejected",
    ],
    'gender_list' => [
        MemberGender::MALE->value => 'Male',
        MemberGender::FEMALE->value => 'Female',

    ],
    'marital_status' => [
        MemberGender::MALE->value => [
            MaritalStatus::MARRIED->value => "Married",
            MaritalStatus::WIDOW->value => "Widow",
            MaritalStatus::DEAD->value => "Dead",
            MaritalStatus::DIVORCED->value => "Divorced",
            MaritalStatus::SINGLE->value => "Single",
        ],
        MemberGender::FEMALE->value => [
            MaritalStatus::MARRIED->value => "Married",
            MaritalStatus::WIDOW->value => "Widow",
            MaritalStatus::DEAD->value => "Dead",
            MaritalStatus::DIVORCED->value => "Divorced",
            MaritalStatus::SINGLE->value => "Single",
        ],
    ],
    'member_request_types' => [
        MemberRequestTypes::CHILD->value => "Add child",
        MemberRequestTypes::BOY_CHILD->value => "Add Boy",
        MemberRequestTypes::GIRL_CHILD->value => "Add girl",
        MemberRequestTypes::CHILD_HUSBAND->value => "Add child husband",
        MemberRequestTypes::CHILD_WIFE->value => "Add child wife",
        MemberRequestTypes::WIVES->value => "Add wife",
        MemberRequestTypes::BORN->value => "Add Born",
        MemberRequestTypes::DEATHS->value => "Add Death",
    ],
    'aid_attachment_titles' => [
        AidAttachmentTitles::BILLS->value => "Bills",
        AidAttachmentTitles::DEFINITION_OF_BENEFICIARY_STATUS->value => "Definition of Beneficiary Status",
        AidAttachmentTitles::FAMILY_BOOK->value => "Family Book",
        AidAttachmentTitles::MARRIAGE_CONTRACT->value => "Marriage Contract",
        AidAttachmentTitles::Monthly_deduction_contract->value => "Monthly Deduction Contract",
        AidAttachmentTitles::NATIONAL_ID->value => "National Id",
        AidAttachmentTitles::RENT_CONTRACT->value => "Rent Contract",
        AidAttachmentTitles::SALARY->value => "Salary",
    ],
    'service_introducer_list' => [
        ServiceIntroducersTypes::COMPANY->value => "company",
        ServiceIntroducersTypes::INSTITUTION->value => "individual",
    ],
    'category_types_list' => [
        CategoryTypes::AID->value => "Aid",
        CategoryTypes::NEWS->value => "News",
        CategoryTypes::OFFERED_SERVICE->value => "Offered Service",
        CategoryTypes::REQUESTED_SERVICE->value => "Requested Service",
        CategoryTypes::SERVICE_INSTITUTION->value => "Service Companies/Institution and Individual",
        CategoryTypes::CONTACT_TYPES->value => "Contact types",

    ],
    'relations_types_list' => [
        RelationTypes::BROTHER->value => "brother",
        RelationTypes::DAUGHTER->value => "daughter",
        RelationTypes::SISTER->value => "sister",
        RelationTypes::SON->value => "son",
        RelationTypes::SON_OF_BROTHER->value => "son of brother",
        RelationTypes::SON_OF_SISTER->value => "son of sister",
        RelationTypes::DAUGHTER_OF_BROTHER->value => "daughter of brother",
        RelationTypes::DAUGHTER_OF_SISTER->value => "daughter of sister",
        RelationTypes::GRANDSON->value => "grandson",
        RelationTypes::GRAND_DAUGHTER->value => "grand daughter"
    ],
    "live_streaming" => "Live streaming (Embedded code)",
    "live_streaming_type" => "Live streaming type",
    "live_streaming_type_values" => [
        LiveStreamingTypes::X->value => "X",
        LiveStreamingTypes::YOUTUBE->value => "Youtube"
    ],

    'marital_status_text' => 'Marital Status',

    // Direct Status translations for toLabel method
    Status::REJECTED->value => "Rejected",
    Status::ACCEPTED->value => "Accepted",
    Status::PENDING->value => "Pending",

    // Service Types translations for toLabel method
    1 => "Offered",
    2 => "Requested",

    'library_types' => [
        LibraryTypes::IMAGES->value => "Images",
        LibraryTypes::VIDEOS->value => "Videos",
        LibraryTypes::DOCUMENTS->value => "Documents",
    ],

    // Social Media
    'social_media' => 'Social Media',

    // City
    'city' => 'City',
    'cities' => 'Cities',

    // Generation
    'generation' => 'Generation',
    'generations' => 'Generations',

    // Library
    'library' => 'Library',
    'libraries' => 'Libraries',
    'library_information' => 'Library Information',
    'library_type' => 'Library Type',

    // Album
    'album' => 'Album',
    'albums' => 'Albums',
    'album_information' => 'Album Information',
    'date' => 'Date',
    'description' => 'Description',
    'is_pined' => 'Is Pinned',
    'album_comments' => 'Album Comments',
    'album_comment' => 'Album Comment',

    // Messages
    'message' => 'Message',
    'messages' => 'Messages',
    'message_status' => [
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
        'rejected' => 'Rejected',
    ],

    // Aid Category
    'aid_category' => 'Aid Category',
    'aid_categories' => 'Aid Categories',

    // Contact Type Category
    'contact_type_category' => 'Contact Type Category',
    'contact_type_categories' => 'Contact Type Categories',

    // Donation Type Category
    'donation_type' => 'Donation Type',
    'donation_types' => 'Donation Types',
    'donation' => 'Donation',
    'subscription' => 'Subscription',
    'donation_share_price' => 'Donation Share Price',
    'donation_monthly_price' => 'Donation Monthly Price',
    'please_provide_either_shares_or_fixed_amount' => 'Please provide either number of shares or fixed amount, not both.',
    'subscribers_required_for_subscription' => 'Subscribers are required for subscription type donations.',
    'donation_feature_not_enabled' => 'Donation feature is not enabled.',
    'failed_to_create_donation' => 'Failed to create donation.',
    'failed_to_create_product' => 'Failed to create product.',
    'payment_receipt' => 'Payment Receipt',
    'attach_payment_receipt_image' => 'Attach payment receipt image',
    'view_receipt' => 'View Receipt',
    'failed_to_update_product' => 'Failed to update product.',
    'number_of_shares' => 'Number of Shares',
    'number_of_months' => 'Number of Months',
    'number_of_months_required_for_subscription' => 'Number of months is required for subscription type donations.',
    'fixed_amount' => 'Fixed Amount',
    'total_amount' => 'Total Amount',
    'subscribers' => 'Subscribers',
    'notes' => 'Notes',
    'donations' => 'Donations',
    'riyal' => 'SAR',

    // Product Types
    'product_type' => 'Product Type',
    'product_types' => 'Product Types',

    // Products
    'product' => 'Product',
    'products' => 'Products',
    'price' => 'Price',
    'add_image' => 'Add Image',

    // Orders
    'order' => 'Order',
    'orders' => 'Orders',
    'delivery_address' => 'Delivery Address',
    'quantity' => 'Quantity',
    'lat' => 'Latitude',
    'long' => 'Longitude',
    'store_management' => 'Store Management',
    'order_status' => [
        'pending' => 'Pending',
        'preparing' => 'Preparing',
        'out_for_delivery' => 'Out for Delivery',
        'delivering' => 'Delivering',
        'finished' => 'Finished',
        'cancelled' => 'Cancelled',
    ],

    // News Category
    'news_category' => 'News Category',
    'news_categories' => 'News Categories',

    // Offered Service Category
    'offered_service_category' => 'Offered Service Category',
    'offered_service_categories' => 'Offered Service Categories',

    // Requested Service Category
    'requested_service_category' => 'Requested Service Category',
    'requested_service_categories' => 'Requested Service Categories',

    // Service Institution Category
    'service_institution_category' => 'Service Institution Category',
    'service_institution_categories' => 'Service Institution Categories',

    // Services
    'services' => 'Services',
    'service' => 'Service',
    'offered_service' => 'Offered Service',
    'offered_services' => 'Offered Services',
    'requested_service' => 'Requested Service',
    'requested_services' => 'Requested Services',
    'service_information' => 'Service Information',
    'change_status' => 'Change Status',
    'list_service_beneficiaries' => 'List Service Beneficiaries',

    // Coupon Category
    'coupon_category' => 'Coupon Category',
    'coupon_categories' => 'Coupon Categories',
    'coupon_category_information' => 'Coupon Category Information',

    // Coupon
    'coupon' => 'Coupon',
    'coupons' => 'Coupons',
    'coupon_information' => 'Coupon Information',
    'code' => 'Code',
    'start_date' => 'Start Date',
    'end_date' => 'End Date',
    'using_count' => 'Usage Limit',
    'applied_for_all' => 'Applied For All',
    'discount_percentage' => 'Discount Percentage',
    'family_members' => 'Family Members',
    'number_of_uses' => 'Number of Uses',

    // Store
    'store' => 'Store',
    'stores' => 'Stores',
    'store_information' => 'Store Information',
    'user_information' => 'User Information',
    'family_store' => 'Family Store',
    'address' => 'Address',

    // AidResource.php translations
    'basic_information' => 'Basic Information',
    'name' => 'Name',
    'phone' => 'Phone',
    'national_id' => 'National ID',
    'age' => 'Age',
    'member' => 'Member',
    'members' => 'Members',
    'aid_type' => 'Aid Type',
    'housing_information' => 'Housing Information',
    'house_status' => 'House Status',
    'rent_value' => 'Rent Value',
    'family_information' => 'Family Information',
    'social_status' => 'Social Status',
    'number_of_boys' => 'Number of Boys',
    'number_of_girls' => 'Number of Girls',
    'is_father_alive' => 'Is Father Alive',
    'is_mother_alive' => 'Is Mother Alive',
    'employment_and_insurance' => 'Employment and Insurance',
    'is_employed' => 'Is Employed',
    'has_insurance' => 'Has Insurance',
    'insurance_value' => 'Insurance Value',
    'has_citizen_account' => 'Has Citizen Account',
    'citizen_account_value' => 'Citizen Account Value',
    'reason_and_status' => 'Reason and Status',
    'reason' => 'Reason',
    'status' => 'Status',
    'member_name' => 'Member Name',
    'change_status' => 'Change Status',

    // ChildHusbandResource.php translations
    'member_management' => 'Member Management',
    'child_husband_information' => 'Child Husband Information',
    'husband' => 'Husband',
    'child' => 'Child',

    'children' => 'Children',

    // CityResource.php translations
    'settings' => 'Settings',
    'city_information' => 'City Information',
    'is_active' => 'Is Active?',
    'active' => 'Active',

    // CategoryResource.php translations
    'categories' => 'Categories',
    'name_en' => 'Name (English)',
    'name_ar' => 'Name (Arabic)',
    'icon' => 'Icon',
    'account_number' => 'Account Number',
    'bank_account' => 'Bank Account',
    'bank_accounts' => 'Bank Accounts',

    // ChildWifeResource.php translations
    'child_wife_information' => 'Child Wife Information',
    'wife' => 'Wife',

    // ChildResource.php translations
    'child_information' => 'Child Information',
    'birth_date' => 'Birth Date',
    'birth_year' => 'Birth Year',
    'gender' => 'Gender',
    'parent' => 'Parent',
    'partner' => 'Partner',

    // FamilyPositionResource.php translations
    'family_position' => 'Family Position',
    'family_positions' => 'Family Positions',

    // DeathCaseResource.php translations
    'death_case' => 'Death Case',
    'death_cases' => 'Death Cases',
    'death_case_information' => 'Death Case Information',
    'death_date' => 'Death Date',
    'burial_location' => 'Burial Location',
    'location' => 'Location',
    'latitude' => 'Latitude',
    'longitude' => 'Longitude',

    // GenerationResource.php translations
    'generation_information' => 'Generation Information',
    'color' => 'Color',

    // NewsResource.php translations
    'news' => 'News',

    // SocialMediaResource.php translations
    'social_media_information' => 'Social Media Information',
    'url' => 'URL',

    // WifeResource.php translations
    'wife' => 'Wife',
    'wives' => 'Wives',
    'wife_information' => 'Wife Information',
    'full_name' => 'Full Name',
    'family_name' => 'Family Name',
    'wife_member' => 'Wife Member',
    'marriage_date' => 'Marriage Date',

    // VolunteerJobResource.php translations
    'volunteer_job' => 'Volunteer Job',
    'volunteer_jobs' => 'Volunteer Jobs',
    'job_steps' => 'Job Steps',
    'steps' => 'Steps',
    'step_title_en' => 'Step Title (English)',
    'step_title_ar' => 'Step Title (Arabic)',
    'add_step' => 'Add Step',
    'address_en' => 'Address (English)',
    'address_ar' => 'Address (Arabic)',
    'phone_number' => 'Phone Number',
    'google_map_link' => 'Google Map Link',
    'map_link' => 'Map Link',
    'free' => 'Free',
    'free_jobs' => 'Free Jobs',
    'paid_jobs' => 'Paid Jobs',
    'view_volunteers' => 'View Volunteers',
    'image' => 'Image',
    'attachments' => 'Attachments',

    'basic_information' => 'Basic Information',
    'title_en' => 'Title (English)',
    'title_ar' => 'Title (Arabic)',
    'description_en' => 'Description (English)',
    'description_ar' => 'Description (Arabic)',
    'baby_name_en' => 'Baby Name (English)',
    'baby_name_ar' => 'Baby Name (Arabic)',
    'deceased_name_en' => 'Name of the deceased (English)',
    'deceased_name_ar' => 'Name of the deceased (Arabic)',
    'bride_name_en' => 'Bride Name (English)',
    'bride_name_ar' => 'Bride Name (Arabic)',
    'first_text_en' => 'First Text (English)',
    'first_text_ar' => 'First Text (Arabic)',
    'father_name_en' => 'Father Name (English)',
    'father_name_ar' => 'Father Name (Arabic)',
    'groom_name_en' => 'Groom Name (English)',
    'groom_name_ar' => 'Groom Name (Arabic)',
    'second_text_en' => 'Second Text (English)',
    'second_text_ar' => 'Second Text (Arabic)',
    'release_date' => 'Release Date',
    'media' => 'Media',
    'thumbnail' => 'Thumbnail',
    'burial_site' => 'Burial Site',
    'search_location' => 'Search Location',
    'enter_address_to_search' => 'Enter address to search',
    'wedding_images' => 'Wedding Images',
    'images' => 'Images',
    'title' => 'Title',

    // NewbornResource.php translations
    'newborn' => 'Newborn',
    'newborns' => 'Newborns',
    'newborn_information' => 'Newborn Information',
    'father_name' => 'Father Name',
    'mother_name' => 'Mother Name',
    'relation' => 'Relation',
    'branch' => 'Branch',
    'host_branch' => 'Host Branch',
    'contact_phone' => 'Contact Phone',
    'created_at' => 'Created At',
    'updated_at' => 'Updated At',

    // AidResource.php translations
    'aid' => 'Aid',
    'aids' => 'Aids',

    // CommentResource.php translations
    'comment' => 'Comment',
    'comments' => 'Comments',
    'type' => 'Type',
    'model' => 'Model',
    'comment_types' => [
        'App\\Models\\News' => 'News',
        'App\\Models\\Album' => 'Album',
    ],

    // MemberResource.php translations
    'email' => 'Email',
    'id_number' => 'ID Number',
    'job' => 'Job',
    'linkedin' => 'LinkedIn',
    'is_notable' => 'Is Notable',
    'hide_phone_number' => 'Hide Phone Number',
    'courses' => 'Courses',
    'social_media_links' => 'Social Media Links',
    'platform' => 'Platform',
    'username' => 'Username',
    'password' => 'Password',
    'password_confirmation' => 'Password Confirmation',
    'views' => 'Views',

    // MessageResource.php translations
    'message_information' => 'Message Information',
    'existing_comments' => 'Existing Comments',
    'date' => 'Date',
    'by' => 'By',
    'add_comment' => 'Add Comment',

    // MembersStatsWidget.php translations
    'total_members' => 'Total Members',
    'all_registered_members' => 'All registered members',
    'active_members' => 'Active Members',
    'members_with_accepted_status' => 'Members with accepted status',
    'inactive_members' => 'Inactive Members',
    'members_with_rejected_status' => 'Members with rejected status',
    'new_members' => 'New Members',
    'members_with_pending_status' => 'Members with pending status',

    // OtherStatsWidget.php translations
    'total_registered_newborns' => 'Total registered newborns',
    'total_registered_death_cases' => 'Total registered death cases',
    'total_registered_aids' => 'Total registered aids',
    'total_messages' => 'Total messages',

    'name_institution_company_individuals' => 'Name (Institution-Company/Individuals)',
    'service_introducer' => 'Service Introducer',
    'whatsapp' => 'Whatsapp',
    'service_type' => 'Service Type',
    'beneficiary_id' => 'Beneficiary ID',
    'service_name' => 'Service Name',
    'member_name' => 'Member Name',
    'member_phone' => 'Member Phone',
    'member_email' => 'Member Email',
    'is_mail_sent' => 'Is Mail Sent',
    'yes' => 'Yes',
    'no' => 'No',
    'send_mail' => 'Send Mail',
    'mail_sent_success' => 'Mail has been sent successfully!',
    'origin__en' => 'Origin (English)',
    'origin__ar' => 'Origin (Arabic)',
    'about_us__en' => 'About Us (English)',
    'about_us__ar' => 'About Us (Arabic)',
    'contact_email' => 'Contact Email',
    'meeting_title_en' => 'Meeting Title (English)',
    'meeting_title_ar' => 'Meeting Title (Arabic)',
    'meeting_date' => 'Meeting Date',
    'meeting_link' => 'Meeting Link',
    'generation_guide__en' => 'Generation Guide (English)',
    'generation_guide__ar' => 'Generation Guide (Arabic)',
    'whatsapp_phone' => 'Whatsapp Phone',
    'show_meeting' => 'Show Meeting',
    'facebook_link' => 'Facebook Link',
    'x_link' => 'X Link',
    'instagram_link' => 'Instagram Link',
    'snapchat_link' => 'Snapchat Link',
    'volunteer_mail' => 'Volunteer Mail',
    'beneficiary_mail' => 'Beneficiary Mail',
    'store_link' => 'Store Link',
    'original_image' => 'Original Image',
    'family_logo' => 'Family Logo',
    'family_tree' => 'Family Tree',

    // Navigation Groups
    'aid_management' => 'Aid Management',
    'comments_management' => 'Comments Management',
    'coupons' => 'Coupons',
    'family_management' => 'Family Management',
    'communication' => 'Communication',
    'news_management' => 'News Management',
    'services' => 'Services',
    'volunteer_management' => 'Volunteer Management',

    'live_settings' => 'Live Settings',
    'edit_live_settings' => 'Edit Live Settings',
    'main_settings' => 'Main Settings',
    'editmain_settings' => 'Edit Main Settings',
    'store_settings' => 'Store Settings',
    'editstore_settings' => 'Edit Store Settings',
    'shajara_images' => 'Shajara Images',
    'editshajara_images' => 'Edit Shajara Images',
    'id' => 'ID',
    'category' => 'category',
    'avatar' => 'avatar',
    'country_code' => 'Country Code',
    'about' => 'About',
    'cost' => 'Cost',
    'viewed' => 'Viewed',
    'mail_sent' => 'Mail Sent',
    'mark_as_viewed' => 'Marked as viewed',
    'mark_as_not_viewed' => 'Marked as not viewed',
    'not_viewed' => 'Not Viewed',
    'not_mail_sent' => 'Mail Not Sent',
    'Volunteers for' => 'Volunteers for',
    'no_volunteers' => 'No volunteers',
    'no_beneficiaries' => 'No Beneficiaries',
    'save' => 'Save',
    'Failed to update settings' => 'Failed to update settings',
    'Settings updated successfully' => 'Settings updated successfully',
    'branches' => 'Branches',
    'branch_information' => 'Branch Information',
    'ancestor' => 'Ancestor',
    'tree' => 'Tree',
    'orphan_records' => 'Orphan Records',
    'import_data' => 'Import Data',
    'download_sample' => 'Download Sample',

    // ImportTree.php translations
    'import_family_tree_data' => 'Import Family Tree Data',
    'upload_excel_description' => 'Upload an Excel file to import family tree data.',
    'excel_file' => 'Excel File',
    'tree_type' => 'Tree Type',
    'structural' => 'Structural',
    'static' => 'Static',
    'import_successful' => 'Import successful',
    'import_failed' => 'Import failed',
    'import_error_message' => 'An error occurred during the import process. Please check the logs for more information.',
    'import_tree' => 'Import Tree',
    'import_static_tree' => 'Import Tree',
    'importing' => 'Importing',
    'male' => 'Male',
    'female' => 'Female',
    'deceased' => 'Deceased',
    'alive' => 'Alive',
    'tree_path' => 'Tree Path',
    'remove_all_records' => 'Remove All Records',
    'remove_all_records_confirmation' => 'Are you sure you want to remove all records? This action cannot be undone.',
    'yes_remove_all' => 'Yes, Remove All',
    'all_records_removed' => 'All records have been removed',
    'successfully_removed_records' => 'Successfully removed :count records.',
    'branch_delete_warning' => 'Warning: Deleting this branch will also delete all related records from Person, Member, Newborn, FamilyTree, DeathCase, and SubscriptionSubscriber.',
    'branch_delete_confirmation' => 'Are you sure you want to delete this branch and all its related records?',
    'yes_delete_branch' => 'Yes, Delete Branch'
];
