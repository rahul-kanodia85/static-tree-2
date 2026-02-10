<?php

namespace App\Http\Requests\API;

use App\Enums\RelationTypes;
use App\Rules\WordsCount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDeathCaseRequest extends FormRequest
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
            'name' => ['required', new WordsCount(5)],
            'branch_id' => 'required|exists:branches,id',
            'death_date' => 'required|date_format:Y-m-d',
            'relation' => ['required', Rule::in(RelationTypes::list())],
            'burial_location_longitude' => 'nullable|numeric',
            'burial_location_latitude' => 'nullable|numeric'
        ];
    }
}
