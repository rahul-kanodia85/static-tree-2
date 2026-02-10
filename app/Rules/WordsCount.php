<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class WordsCount implements Rule
{
    /**
     * The exact number of words required.
     *
     * @var int
     */
    protected $count;

    /**
     * Create a new rule instance.
     *
     * @param int $count
     * @return void
     */
    public function __construct(int $count)
    {
        $this->count = $count;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        // Check if the string contains only Arabic characters and spaces
        if (!preg_match('/^[\p{Arabic}\s]+$/u', $value)) {
            return false;
        }

        // Split the string by spaces and count the words
        $words = preg_split('/\s+/', trim($value));

        // Check if there are exactly the required number of words
        return count($words) === $this->count;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return trans(
            'validation.custom.name.words_count',
            ['min' => $this->count]
            , request()->header('X-localization')
        );
    }
}
