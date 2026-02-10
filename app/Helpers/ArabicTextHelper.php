<?php

namespace App\Helpers;

use I18N_Arabic_Glyphs;

class ArabicTextHelper
{
    /**
     * Process Arabic text for proper display in PDF
     *
     * @param string $text
     * @return string
     */
    public static function process(string $text): string
    {
        if (empty($text)) {
            return $text;
        }

        try {
            $Arabic = new I18N_Arabic_Glyphs('Glyphs');
            // Process Arabic text with proper glyph shaping
            // The second parameter (150) is the line length for text wrapping
            return $Arabic->utf8Glyphs($text, 150);
        } catch (\Exception $e) {
            // If ar-php fails, return original text
            return $text;
        }
    }

    /**
     * Check if text contains Arabic characters
     *
     * @param string $text
     * @return bool
     */
    public static function containsArabic(string $text): bool
    {
        return preg_match('/[\x{0600}-\x{06FF}]/u', $text);
    }

    /**
     * Process text only if it contains Arabic characters
     *
     * @param string $text
     * @return string
     */
    public static function processIfArabic(string $text): string
    {
        if (self::containsArabic($text)) {
            return self::process($text);
        }
        return $text;
    }
}

