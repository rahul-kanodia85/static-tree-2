<?php

namespace App\Http\Requests\API;

use App\Enums\CategoryTypes;
use App\Enums\ServiceIntroducersTypes;
use App\Enums\ServiceTypes;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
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
        $category_types = [
            ServiceTypes::OFFERED->value => CategoryTypes::OFFERED_SERVICE->value,
            ServiceTypes::REQUESTED->value => CategoryTypes::REQUESTED_SERVICE->value
        ];
        return [
            "name" => ["required"],
            "service_introducer" => ["required", Rule::in(ServiceIntroducersTypes::list())],
            "category_id" => ["required", Rule::exists("categories", "id")->where("type", $category_types[$this->type])],
            "email" => [Rule::requiredIf($this->type == ServiceTypes::OFFERED->value)],
            "whatsapp" => [Rule::requiredIf($this->type == ServiceTypes::REQUESTED->value)],
            "address" => ["required"],
            "latitude" => ["required"],
            "longitude" => ["required"],
            "short_description" => ["required"],
            "description" => ["required"],
            'attachments' => ['nullable', "array"],
            'deleted_attachments' => ['nullable', "array"], //in case update
        ];
    }
}
