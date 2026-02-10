<?php

namespace App\Http\Requests\API;

use App\Enums\HouseStatus;
use App\Enums\SocialStatus;
use App\Rules\WordsCount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAidRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            "city_id" => ["required", "exists:cities,id"],
            "category_id" => ["required", "exists:categories,id"],
            "name" => ["required", new WordsCount(5)],
            "phone" => ["required"],
            // "uploaded_attachments" => ["required", "array"],
            'attachments' => ['nullable', "array"],
            // "uploaded_attachments.*" => ["required", Rule::in(AidAttachmentTitles::LIST)],
            "national_id" => ["required"],
            "age" => ["required"],
            "house_status" => ["required", Rule::in(HouseStatus::list())],
            "rent_value" => [Rule::requiredIf($this->house_status == HouseStatus::RENT)],
            "social_status" => ["required", Rule::in(SocialStatus::list())],
            "num_boys" => ["nullable"],
            "num_girls" => ["nullable"],
            "is_employee" => ["required", Rule::in([1, 0])],
            "is_father_live" => ["required", Rule::in([1, 0])],
            "is_mother_live" => ["required", Rule::in([1, 0])],
            "has_insurance" => ["required", Rule::in([1, 0])],
            "insurance_value" => [Rule::requiredIf($this->has_insurance == 1)],
            "has_citizen_account" => ["required", Rule::in([1, 0])],
            "citizen_account_value" => [Rule::requiredIf($this->has_citizen_account == 1)],
            "reason" => ["required"],
            "recommenders" => ["nullable", "array"],
            "recommenders.*.name" => ["required", new WordsCount(5)],
            "recommenders.*.phone" => ["required", 'digits_between:8,12', 'regex:/^5[0-9]*/'],
        ];
    }
}
