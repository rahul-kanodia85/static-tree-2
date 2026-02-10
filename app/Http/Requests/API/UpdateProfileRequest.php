<?php

namespace App\Http\Requests\API;

use App\Enums\Gender;
use App\Enums\MemberGender;
use App\Rules\WordsCount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
            'name' => ['required', new WordsCount(5)],
            'avatar' => 'nullable|image',
            //'ID_number' => ["nullable", Rule::unique("members", "ID_number")->ignore($this->user()->id)],
            'birth_date' => 'nullable|date|date_format:Y-m-d',
            'email' => ["required", Rule::unique("members", "email")->ignore($this->user()->id)],
            'job' => ["nullable", "string"],
            'mother_name' => ['nullable', new WordsCount(5)],
            'city_id' => 'required|exists:cities,id',
            'branch_id' => 'required|exists:branches,id',
            'gender' => ['required', 'in:' . collect(MemberGender::list())->implode(',')]
        ];
    }
}
