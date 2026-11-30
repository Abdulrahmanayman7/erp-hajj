<?php

namespace App\Modules\SeasonPilgrims\Support;

/**
 * Maps Arabic nationality labels from the supervisor distribution sheet
 * to ISO 3166-1 alpha-2 codes stored on pilgrims.nationality.
 */
final class SupervisorSheetNationalityMap
{
    /** @var array<string, string> */
    private const MAP = [
        'المملكة العربية السعودية' => 'SA',
        'السعودية' => 'SA',
        'مصر' => 'EG',
        'سريلانكا' => 'LK',
        'باكستان' => 'PK',
        'الهند' => 'IN',
        'الأردن' => 'JO',
        'الاردن' => 'JO',
        'إندونيسيا' => 'ID',
        'اندونيسيا' => 'ID',
        'بنجلادش' => 'BD',
        'بنغلاديش' => 'BD',
        'اليمن' => 'YE',
        'السودان' => 'SD',
        'سوريا' => 'SY',
        'فلسطين' => 'PS',
        'لبنان' => 'LB',
        'العراق' => 'IQ',
        'المغرب' => 'MA',
        'تونس' => 'TN',
        'الجزائر' => 'DZ',
        'الكويت' => 'KW',
        'الإمارات' => 'AE',
        'الامارات' => 'AE',
        'قطر' => 'QA',
        'البحرين' => 'BH',
        'عمان' => 'OM',
        'تركيا' => 'TR',
        'نيجيريا' => 'NG',
        'تشاد' => 'TD',
        'مالي' => 'ML',
        'النيجر' => 'NE',
    ];

    public static function toIso(?string $label): ?string
    {
        $raw = trim((string) $label);
        if ($raw === '') {
            return null;
        }

        if (preg_match('/^[A-Za-z]{2,3}$/', $raw) === 1) {
            return mb_strtoupper($raw);
        }

        return self::MAP[$raw] ?? null;
    }

    /**
     * Preferred Arabic label for a stored ISO code (first matching map entry).
     */
    public static function toArabic(?string $iso): ?string
    {
        $code = mb_strtoupper(trim((string) $iso));
        if ($code === '') {
            return null;
        }

        $alpha2 = mb_substr($code, 0, 2);
        foreach (self::MAP as $label => $mapped) {
            if ($mapped === $code || $mapped === $alpha2) {
                return $label;
            }
        }

        return null;
    }
}
