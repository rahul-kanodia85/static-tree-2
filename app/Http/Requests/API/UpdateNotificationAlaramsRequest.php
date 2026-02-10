<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationAlaramsRequest extends FormRequest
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
            'enable_notifications' => ['boolean'],
            'enable_newborn_notification' => ['boolean'],
            'enable_death_case_notification' => ['boolean'],
            'enable_marriage_notification' => ['boolean'],
        ];
    }
}
