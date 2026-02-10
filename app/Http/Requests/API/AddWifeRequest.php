<?php

namespace App\Http\Requests\API;

use App\Rules\WordsCount;
use Illuminate\Foundation\Http\FormRequest;

class AddWifeRequest extends FormRequest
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
            'wife_member_id' => ["required_without:full_name"],
            'full_name' => ["required_without:wife_member_id", new WordsCount(4)],
            'family_name' => ["required_with:full_name", new WordsCount(1)],
        ];
    }
}
