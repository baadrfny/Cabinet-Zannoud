<?php

namespace App\Support;

final class MoroccanPhone
{
    /**
     * Normalize a Moroccan phone number to the international E.164 format (+212XXXXXXXXX).
     */
    public static function normalize(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '00212')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '212')) {
            return '+'.$digits;
        }

        if (str_starts_with($digits, '0')) {
            return '+212'.substr($digits, 1);
        }

        if (strlen($digits) === 9 && preg_match('/^[5-7]/', $digits) === 1) {
            return '+212'.$digits;
        }

        return '+'.$digits;
    }

    public static function isValid(string $phone): bool
    {
        return preg_match('/^\+212[5-7]\d{8}$/', self::normalize($phone)) === 1;
    }

    /**
     * Digits-only national number (e.g. 612345678), useful for format-agnostic phone search.
     */
    public static function nationalDigits(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '00212')) {
            return substr($digits, 5);
        }

        if (str_starts_with($digits, '212')) {
            return substr($digits, 3);
        }

        if (str_starts_with($digits, '0')) {
            return substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Digits-only international number suitable for wa.me links (e.g. 212609394966).
     */
    public static function whatsappNumber(string $phone): string
    {
        return ltrim(self::normalize($phone), '+');
    }
}
