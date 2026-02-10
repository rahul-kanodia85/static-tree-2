<?php

namespace App\Http\Requests\API;

use App\Enums\MemberGender;
use App\Enums\RelationTypes;
use App\Rules\WordsCount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNewbornRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'gender' => ['required', Rule::in(MemberGender::list())],
            'name' => ['required', new WordsCount(1)],
            'branch_id' => ["required", "exists:branches,id"],
            'host_branch_id' => ["nullable", "exists:branches,id"],
            'birthdate' => 'required|date_format:Y-m-d',
            'father_name' => ['required', new WordsCount(5)],
            'mother_name' => ['required', new WordsCount(5)],
            'contact_phone' => 'required',
            'relation' => ["required", Rule::in(RelationTypes::list())]
        ];
    }
}
