<?php

namespace App\Http\Requests\API;

use App\Enums\MaritalStatus;
use App\Enums\MemberGender;
use App\Rules\WordsCount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddChildRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            "gender" => ["required", Rule::in(MemberGender::list())],
            'name' => [$this->child ? "nullable" : "required", new WordsCount(1)],
            'marital_status' => ["required", Rule::in(MaritalStatus::list())],
            'partner_name' => [Rule::requiredIf($this->marital_status == MaritalStatus::MARRIED->value), new WordsCount(5)],
            'partner_member_id' => ["nullable", Rule::exists("members", "id")],
            'birth_date' => ["nullable", "date"],
        ];
    }
}
