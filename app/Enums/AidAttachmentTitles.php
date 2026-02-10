<?php

namespace App\Enums;

enum AidAttachmentTitles: string
{
    case NATIONAL_ID = "national_id";
    case RENT_CONTRACT = "rent_contract";
    case Monthly_deduction_contract = "monthly_deduction_contract";
    case SALARY = "salary";
    case FAMILY_BOOK = "family_book";
    case MARRIAGE_CONTRACT = "marriage_contract";
    case BILLS = "bills";
    case DEFINITION_OF_BENEFICIARY_STATUS = "definition_of_beneficiary_status";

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
        return trans('aks.aid_attachment_titles.' . $this->value, [], $local);
    }
}
