<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoBadWords implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $badwords = config('badwords.words', []);
        $lowercase = strtolower($value);

        foreach ($badwords as $word) {
            if (str_contains($lowercase, $word)) {
                $fail('Isi pengaduan mengandung kata yang tidak pantas. Mohon gunakan bahasa yang sopan.');
                return;
            }
        }
    }
}