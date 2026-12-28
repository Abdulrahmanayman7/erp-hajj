<?php

namespace App\Modules\SeasonPilgrims\Support;

final class SupervisorSheetPhoneNormalizer
{
    public static function normalize(?string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw) ?? '';
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '966') && strlen($digits) >= 12) {
            return '+'.$digits;
        }

        if (str_starts_with($digits, '05') && strlen($digits) === 10) {
            return '+966'.substr($digits, 1);
        }

        if (str_starts_with($digits, '5') && strlen($digits) === 9) {
            return '+966'.$digits;
        }

        if (strlen($digits) <= 32) {
            return '+'.$digits;
        }

        return null;
    }
}
