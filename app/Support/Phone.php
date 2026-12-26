<?php

namespace App\Support;

class Phone
{
    /**
     * Normalize Ukrainian, foreign and short phone numbers.
     *
     * Ukrainian numbers are stored as 380XXXXXXXXX. Foreign numbers keep
     * their country code, and short numbers/extensions are kept as typed.
     *
     * @param mixed $value
     * @return string|null
     */
    public static function normalize($value)
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $raw);
        if ($digits === null || $digits === '') {
            return null;
        }

        $hasInternationalPrefix = str_starts_with($raw, '+') || str_starts_with($raw, '00');
        if ($hasInternationalPrefix) {
            if (str_starts_with($raw, '00')) {
                $digits = substr($digits, 2);
            }

            $length = strlen($digits);
            if ($length < 7 || $length > 15) {
                return null;
            }

            return $digits;
        }

        // Short numbers and extensions.
        if (strlen($digits) <= 8) {
            return $digits;
        }

        if (strlen($digits) === 9) {
            $digits = '380'.$digits;
        } elseif (strlen($digits) === 10 && $digits[0] === '0') {
            $digits = '38'.$digits;
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '80')) {
            $digits = '3'.$digits;
        }

        if (!preg_match('/^\d{7,15}$/', $digits)) {
            return null;
        }

        return $digits;
    }

    /**
     * @param string $digits
     * @return string
     */
    public static function format($digits)
    {
        $value = (string) $digits;

        if (preg_match('/^380\d{9}$/', $value)) {
            return sprintf(
                '+%s %s %s %s %s',
                substr($value, 0, 3),
                substr($value, 3, 2),
                substr($value, 5, 3),
                substr($value, 8, 2),
                substr($value, 10, 2)
            );
        }

        if (preg_match('/^\d{7,15}$/', $value)) {
            return '+'.$value;
        }

        return $value;
    }
}
