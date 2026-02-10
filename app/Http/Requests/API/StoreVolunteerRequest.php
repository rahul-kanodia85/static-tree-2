<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVolunteerRequest extends FormRequest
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
            'name' => 'required',
            'email' => [
                'required',
                Rule::unique('volunteers')->where(function ($query) {
                    return $query->where('volunteer_job_id', $this->volunteer_job->id);
                })
            ],
            'address' => 'required',
            'phone' => [
                'required',
                Rule::unique('volunteers')->where(function ($query) {
                    return $query->where('volunteer_job_id', $this->volunteer_job->id);
                })
            ],
            'service_description' => 'required',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file'
        ];
    }
}
