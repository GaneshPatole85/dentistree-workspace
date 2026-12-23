<?php

namespace App\Support;

class PhoneFormatter
{
    /**
     * Normalize a phone number to international digits (India 91 prefix for 10-digit numbers).
     */
    public static function normalize(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);

        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            return '91' . substr($digits, 1);
        }

        if (strlen($digits) === 10) {
            return '91' . $digits;
        }

        return $digits;
    }
}
