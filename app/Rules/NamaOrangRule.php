<?php

namespace App\Rules;

use App\Support\NamaOrang;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NamaOrangRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $pesan = NamaOrang::cekKesalahan(is_string($value) ? $value : '');
        if ($pesan !== null) {
            $fail($pesan);
        }
    }
}
