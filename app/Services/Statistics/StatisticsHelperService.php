<?php

namespace App\Services\Statistics;

class StatisticsHelperService
{
    /**
     * Format age range based on locale
     *
     * @param int $min Minimum age
     * @param int $max Maximum age
     * @return string Formatted age range
     */
    public function formatAgeRange(int $min, int $max): string
    {
        $locale = request()->header('X-localization', 'ar');

        if ($locale === 'en') {
            return "$min years old : $max years old";
        } else {
            // Convert to Arabic numerals
            $arabicMin = $this->convertToArabicNumerals($min);
            $arabicMax = $this->convertToArabicNumerals($max);

            // Use appropriate Arabic word for "years" based on the number
            $minYears = $min === 1 ? 'سنة' : 'سنوات';
            $maxYears = $max === 1 ? 'سنة' : 'سنوات';

            return "$arabicMin $minYears : $arabicMax $maxYears";
        }
    }

    /**
     * Convert Western Arabic numerals to Eastern Arabic numerals
     *
     * @param int $number Number to convert
     * @return string Eastern Arabic numeral
     */
    public function convertToArabicNumerals(int $number): string
    {
        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $eastern = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

        return str_replace($western, $eastern, (string) $number);
    }
}
