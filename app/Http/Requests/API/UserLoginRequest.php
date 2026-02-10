<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UserLoginRequest extends FormRequest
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
        if ($this->phone && !Str::startsWith($this->phone, 0))
            $this->merge(['phone' => "0" . $this->phone]);

        return [
            'country_code' => 'required',
            'phone' => 'required|exists:members,phone',
            'password' => 'required',
            'player_id' => 'required',
            'device_type' => 'required|in:ANDROID,IOS'
        ];
    }
}
