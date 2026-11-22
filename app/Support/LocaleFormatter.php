<?php

namespace App\Support;

use Carbon\Carbon;
use NumberFormatter;

class LocaleFormatter
{
    /**
     * Convert English digits to Bangla digits.
     */
    public static function banglaDigits(string $value): string
    {
        return strtr($value, [
            '0' => '০',
            '1' => '১',
            '2' => '২',
            '3' => '৩',
            '4' => '৪',
            '5' => '৫',
            '6' => '৬',
            '7' => '৭',
            '8' => '৮',
            '9' => '৯',
        ]);
    }

    /**
     * Format a number according to the active language.
     */
    public static function number(
        int|float|string|null $value,
        int $decimals = 0
    ): string {
        if ($value === null || $value === '') {
            return '';
        }

        $formatter = new NumberFormatter(
            'en_US',
            NumberFormatter::DECIMAL
        );

        $formatter->setAttribute(
            NumberFormatter::MIN_FRACTION_DIGITS,
            $decimals
        );

        $formatter->setAttribute(
            NumberFormatter::MAX_FRACTION_DIGITS,
            $decimals
        );

        $formatted = $formatter->format((float) $value);

        if ($formatted === false) {
            $formatted = number_format((float) $value, $decimals);
        }

        return app()->getLocale() === 'bn'
            ? self::banglaDigits($formatted)
            : $formatted;
    }

    /**
     * Format Bangladeshi Taka.
     */
    public static function currency(
        int|float|string|null $amount
    ): string {
        if ($amount === null || $amount === '') {
            return '';
        }

        $formatted = self::number($amount, 2);

        return app()->getLocale() === 'bn'
            ? $formatted . ' টাকা'
            : '৳' . $formatted;
    }

    /**
     * Format a date using the active language.
     */
    public static function date(
        string|\DateTimeInterface|null $value
    ): string {
        if (! $value) {
            return '';
        }

        $formatted = Carbon::parse($value)
            ->format('j F Y');

        if (app()->getLocale() === 'bn') {
            $formatted = self::translateDateNames($formatted);

            return self::banglaDigits($formatted);
        }

        return $formatted;
    }

    /**
     * Format date and weekday.
     */
    public static function fullDate(
        string|\DateTimeInterface|null $value
    ): string {
        if (! $value) {
            return '';
        }

        $formatted = Carbon::parse($value)
            ->format('l, j F Y');

        if (app()->getLocale() === 'bn') {
            $formatted = self::translateDateNames($formatted);

            return self::banglaDigits($formatted);
        }

        return $formatted;
    }

    /**
     * Format time.
     */
    public static function time(
        string|\DateTimeInterface|null $value
    ): string {
        if (! $value) {
            return '';
        }

        $locale = app()->getLocale();

        $formatted = Carbon::parse($value)
            ->locale($locale)
            ->translatedFormat('g:i A');

        return $locale === 'bn'
            ? self::banglaDigits($formatted)
            : $formatted;
        }

    
        private static function translateDateNames(string $date): string
        {
            $translations = [
                'January' => 'জানুয়ারি',
                'February' => 'ফেব্রুয়ারি',
                'March' => 'মার্চ',
                'April' => 'এপ্রিল',
                'May' => 'মে',
                'June' => 'জুন',
                'July' => 'জুলাই',
                'August' => 'আগস্ট',
                'September' => 'সেপ্টেম্বর',
                'October' => 'অক্টোবর',
                'November' => 'নভেম্বর',
                'December' => 'ডিসেম্বর',

                'Saturday' => 'শনিবার',
                'Sunday' => 'রবিবার',
                'Monday' => 'সোমবার',
                'Tuesday' => 'মঙ্গলবার',
                'Wednesday' => 'বুধবার',
                'Thursday' => 'বৃহস্পতিবার',
                'Friday' => 'শুক্রবার',
            ];

            return strtr($date, $translations);
        }
}