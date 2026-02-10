<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSocialMediaAccountsRequest extends FormRequest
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
        if ($this->social_media_accounts && !is_array($this->social_media_accounts)) {
            $this->merge(["social_media_accounts" => json_decode($this->social_media_accounts, true)]);
        }

        return [
            'social_media_accounts' => 'required|array',
            'social_media_accounts.*.social_media_id' => ["required", "exists:social_media,id"],
            'social_media_accounts.*.link_value' => ["required", "string"]
        ];
    }
}
