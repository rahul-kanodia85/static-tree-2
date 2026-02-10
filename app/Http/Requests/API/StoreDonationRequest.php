<?php

namespace App\Http\Requests\API;

use App\Enums\DonationTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationRequest extends FormRequest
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
            'donation_type_id' => ['required', 'exists:donation_types,id'],
            'number_of_shares' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'number_of_months' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'fixed_amount' => [
                'nullable',
                'numeric',
                'min:0.01',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_receipt' => ['required', 'file', 'mimes:png,jpg,jpeg,pdf', 'max:5120'], // Max 5MB
            'subscribers' => ['nullable', 'array'],
            'subscribers.*.name' => ['nullable', 'string', 'max:255'],
            'subscribers.*.phone' => ['nullable', 'string', 'max:20'],
            'subscribers.*.city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'subscribers.*.branch_id' => ['nullable', 'integer', 'exists:branches,id'],
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        // Laravel automatically parses form-data nested arrays, so check that first
        $subscribers = $this->input('subscribers');
        
        if (is_array($subscribers) && !empty($subscribers)) {
            $normalized = [];
            foreach ($subscribers as $index => $subscriber) {
                if (!is_array($subscriber)) {
                    continue; // Skip non-array entries
                }
                
                $normalizedSubscriber = $subscriber;
                
                // Convert ID fields to integers
                if (isset($subscriber['city_id'])) {
                    if (is_numeric($subscriber['city_id']) && $subscriber['city_id'] !== '') {
                        $normalizedSubscriber['city_id'] = (int) $subscriber['city_id'];
                    } elseif ($subscriber['city_id'] === '') {
                        $normalizedSubscriber['city_id'] = null;
                    }
                }
                
                if (isset($subscriber['branch_id'])) {
                    if (is_numeric($subscriber['branch_id']) && $subscriber['branch_id'] !== '') {
                        $normalizedSubscriber['branch_id'] = (int) $subscriber['branch_id'];
                    } elseif ($subscriber['branch_id'] === '') {
                        $normalizedSubscriber['branch_id'] = null;
                    }
                }
                
                $normalized[] = $normalizedSubscriber;
            }
            
            if (!empty($normalized)) {
                $this->merge(['subscribers' => $normalized]);
                return;
            }
        }
        
        // Fallback: manually parse form-data format if Laravel didn't parse it
        $allInput = $this->all();
        $parsedSubscribers = [];
        $maxIndex = -1;

        foreach ($allInput as $key => $value) {
            if (preg_match('/^subscribers\[(\d+)\]\[(.+)\]$/', $key, $matches)) {
                $index = (int) $matches[1];
                $field = $matches[2];
                $maxIndex = max($maxIndex, $index);
                
                if (!isset($parsedSubscribers[$index])) {
                    $parsedSubscribers[$index] = [];
                }
                
                // Convert ID fields to integers
                if (in_array($field, ['city_id', 'branch_id']) && is_numeric($value) && $value !== '') {
                    $parsedSubscribers[$index][$field] = (int) $value;
                } else {
                    $parsedSubscribers[$index][$field] = $value;
                }
            }
        }

        if ($maxIndex >= 0 && !empty($parsedSubscribers)) {
            $normalized = [];
            for ($i = 0; $i <= $maxIndex; $i++) {
                if (isset($parsedSubscribers[$i]) && is_array($parsedSubscribers[$i])) {
                    $normalized[] = $parsedSubscribers[$i];
                }
            }
            if (!empty($normalized)) {
                $this->merge(['subscribers' => $normalized]);
            }
        }
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Get donation type to determine validation rules
            $donationType = \App\Models\DonationType::find($this->donation_type_id);
            
            if (!$donationType) {
                return; // Let the exists rule handle this
            }

            if ($donationType->type === DonationTypeEnum::DONATION->value) {
                // For donation type: validate either number_of_shares OR fixed_amount
                $numberOfShares = $this->input('number_of_shares');
                $fixedAmount = $this->input('fixed_amount');

                // Convert empty strings to null
                $numberOfShares = $numberOfShares === '' || $numberOfShares === null ? null : $numberOfShares;
                $fixedAmount = $fixedAmount === '' || $fixedAmount === null ? null : $fixedAmount;

                // Ensure at least one is provided
                if (is_null($numberOfShares) && is_null($fixedAmount)) {
                    $validator->errors()->add('number_of_shares', __('aks.please_provide_either_shares_or_fixed_amount'));
                    $validator->errors()->add('fixed_amount', __('aks.please_provide_either_shares_or_fixed_amount'));
                }

                // Ensure not both are provided
                if (!is_null($numberOfShares) && !is_null($fixedAmount)) {
                    $validator->errors()->add('number_of_shares', __('aks.please_provide_either_shares_or_fixed_amount'));
                    $validator->errors()->add('fixed_amount', __('aks.please_provide_either_shares_or_fixed_amount'));
                }
            } elseif ($donationType->type === DonationTypeEnum::SUBSCRIPTION->value) {
                // For subscription type: validate number_of_months is required
                $numberOfMonths = $this->input('number_of_months');
                $numberOfMonths = $numberOfMonths === '' || $numberOfMonths === null ? null : $numberOfMonths;

                if (is_null($numberOfMonths)) {
                    $validator->errors()->add('number_of_months', __('validation.required', ['attribute' => __('aks.number_of_months')]));
                }

                // Validate subscribers array (required, at least 1 subscriber)
                $subscribers = $this->input('subscribers');
                
                // Ensure subscribers is a proper array
                if (empty($subscribers) || !is_array($subscribers) || count($subscribers) < 1) {
                    $validator->errors()->add('subscribers', __('aks.subscribers_required_for_subscription'));
                } else {
                    // Validate each subscriber has all required fields
                    foreach ($subscribers as $index => $subscriber) {
                        // Ensure subscriber is an array
                        if (!is_array($subscriber)) {
                            continue;
                        }
                        
                        // Use array_key_exists to check for keys, even if value is null
                        if (!array_key_exists('name', $subscriber) || trim((string)($subscriber['name'] ?? '')) === '') {
                            $validator->errors()->add("subscribers.{$index}.name", __('validation.required', ['attribute' => __('aks.name')]));
                        }
                        if (!array_key_exists('phone', $subscriber) || trim((string)($subscriber['phone'] ?? '')) === '') {
                            $validator->errors()->add("subscribers.{$index}.phone", __('validation.required', ['attribute' => __('aks.phone')]));
                        }
                        if (!array_key_exists('city_id', $subscriber) || $subscriber['city_id'] === '' || $subscriber['city_id'] === null) {
                            $validator->errors()->add("subscribers.{$index}.city_id", __('validation.required', ['attribute' => __('aks.city')]));
                        }
                        if (!array_key_exists('branch_id', $subscriber) || $subscriber['branch_id'] === '' || $subscriber['branch_id'] === null) {
                            $validator->errors()->add("subscribers.{$index}.branch_id", __('validation.required', ['attribute' => __('aks.branch')]));
                        }
                    }
                }
            }
        });
    }

    /**
     * Get validated data with normalized values
     *
     * @return array
     */
    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);

        // Ensure all keys exist in the array, even if null
        if (!isset($data['number_of_shares'])) {
            $data['number_of_shares'] = null;
        }
        if (!isset($data['number_of_months'])) {
            $data['number_of_months'] = null;
        }
        if (!isset($data['fixed_amount'])) {
            $data['fixed_amount'] = null;
        }

        // Normalize empty strings to null
        if (isset($data['number_of_shares']) && $data['number_of_shares'] === '') {
            $data['number_of_shares'] = null;
        }
        if (isset($data['number_of_months']) && $data['number_of_months'] === '') {
            $data['number_of_months'] = null;
        }
        if (isset($data['fixed_amount']) && $data['fixed_amount'] === '') {
            $data['fixed_amount'] = null;
        }

        return $data;
    }
}

