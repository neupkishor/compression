<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class PhoneNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        //phone number should be of 10 digits and start from 9.
        if (! preg_match('/^(\+977)?[9][0-9]{9}$/', $value)) {
            $fail('The :$attribute is not a valid phone number.');
        }
    }
}
