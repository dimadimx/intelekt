<?php

namespace App\Support;

class Phone
{
    /**
     * Bring a Ukrainian number to 380XXXXXXXXX.
     *
     * @param mixed $value
     * @return string|null
     */
    public static function normalize($value)
    {
        $digits = preg_replace('/\D+/', '', (string) $value);

        if ($digits === null || $digits === '') {
            return null;
        }

        if (strlen($digits) === 10 && $digits[0] === '0') {
            $digits = '38'.$digits;
        } elseif (strlen($digits) === 11 && strpos($digits, '80') === 0) {
            $digits = '3'.$digits;
        } elseif (strlen($digits) === 9) {
            $digits = '380'.$digits;
        }

        if (!preg_match('/^380\d{9}$/', $digits)) {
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
        if (!preg_match('/^380\d{9}$/', (string) $digits)) {
            return (string) $digits;
        }

        return sprintf(
            '+%s %s %s %s %s',
            substr($digits, 0, 3),
            substr($digits, 3, 2),
            substr($digits, 5, 3),
            substr($digits, 8, 2),
            substr($digits, 10, 2)
        );
    }
}
