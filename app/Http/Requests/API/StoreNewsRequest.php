<?php

namespace App\Http\Requests\API;

use App\Rules\WordsCount;
use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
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
            'title_en' => 'required|string',
            'title_ar' => 'required|string',
            'description_en' => 'required_unless:category_id,2,3|string',
            'description_ar' => 'required_unless:category_id,2,3|string',
            'category_id' => 'required|exists:categories,id',
            // Grooming Request
            'bride_name' => 'required_if:category_id,3|string',
            'groom_name' => 'required_if:category_id,3|string',
            // Newborn Request
            'baby_name' => ['required_if:category_id,1'],
            'father_name' => ['required_if:category_id,1', new WordsCount(5)],
            // Death Request
            'birthdate' => 'required_if:category_id,1|string',
            'deceased_name' => 'required_if:category_id,2|string',
            'death_date' => 'required_if:category_id,2|date',
            'death_location' => 'required_if:category_id,2|string',
            'death_location_latitude' => 'required_if:category_id,2',
            'death_location_longitude' => 'required_if:category_id,2',
            // Images if needed
            'images' => 'nullable|array',
            'images.*' => 'image',
        ];
    }
}
