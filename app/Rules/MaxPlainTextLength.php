<?php

namespace App\Rules;

use App\Support\RichText;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MaxPlainTextLength implements ValidationRule
{
    public function __construct(private int $max, private ?string $label = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && RichText::plainLength($value) > $this->max) {
            $fail(($this->label ?: 'Kolom ini').' maksimal '.$this->max.' karakter.');
        }
    }
}
