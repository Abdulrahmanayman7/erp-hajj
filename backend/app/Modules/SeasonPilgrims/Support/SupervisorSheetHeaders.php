<?php

namespace App\Modules\SeasonPilgrims\Support;

/**
 * Exact Arabic headers from «توزيع الحجاج على المشرفين.xlsx».
 */
final class SupervisorSheetHeaders
{
    public const BOOKING = 'رقم الحجز';

    public const NATIONAL_ID = 'رقم الهوية';

    public const PHONE = 'رقم الجوال';

    public const CITY = 'المدينة';

    public const FULL_NAME = 'اسم الحاج';

    public const GENDER = 'الجنس';

    public const DATE_OF_BIRTH = 'تاريخ الميلاد';

    public const NATIONALITY = 'الجنسية';

    public const BUS = 'الباص';

    /** Optional trailing column in repair workbooks (ignored on import). */
    public const ERROR_REASON = 'سبب الخطأ';

    /**
     * @return list<string>
     */
    public static function ordered(): array
    {
        return [
            self::BOOKING,
            self::NATIONAL_ID,
            self::PHONE,
            self::CITY,
            self::FULL_NAME,
            self::GENDER,
            self::DATE_OF_BIRTH,
            self::NATIONALITY,
            self::BUS,
        ];
    }
}
