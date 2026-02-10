<?php

namespace App\Http\Requests\API;

use App\Rules\WordsCount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'tree_id' => ["required_without:name", "exists:people,id"],
            'name' => ["required_without:tree_id"],
            'country_code' => ['required', 'regex:/^(\+966|966)$/'],
            'phone' => ['required', 'unique:members,phone', 'regex:/^0?5\d{8}$/'],
            'email' => ["nullable", 'email', "unique:members,email"],
            'password' => [
                'required',
                Password::min(8)
                    ->letters()
                    ->numbers()
                    ->symbols()
            ],
            'branch_id' => ["required", "exists:branches,id"],
            'city_id' => ["required", "exists:cities,id"],
            'code' => 'required|size:4',
            'player_id' => 'required',
            'type' => 'required|in:ANDROID,IOS',
            'gender' => 'in:0,1'
        ];
    }
}
