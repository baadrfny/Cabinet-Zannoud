<?php

namespace App\Rules;

use App\Support\MoroccanPhone as MoroccanPhoneSupport;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class MoroccanPhone implements ValidationRule
{
    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! MoroccanPhoneSupport::isValid($value)) {
            $fail(__('messages.validation.phone'));
        }
    }
}
