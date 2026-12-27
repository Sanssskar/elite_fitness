<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NepaliMobile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match('/^9[678][0-9]{8}$/D', $value)) {
            $fail('Enter a valid 10-digit mobile number starting with 98, 97 or 96.');
            return;
        }

        $rest = substr($value, 2);

        $isFake = preg_match('/([0-9])\1{5,}/', $value)    // 9800000000
            || preg_match('/^([0-9]{2})\1{3}$/D', $rest)   // 9812121212
            || str_contains('01234567890123456789', $rest)  // 9812345678
            || str_contains('98765432109876543210', $rest); // 9876543210

        if ($isFake) {
            $fail('Please enter your real mobile number.');
        }
    }
}
