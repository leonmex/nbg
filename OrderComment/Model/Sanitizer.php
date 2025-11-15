<?php
declare(strict_types=1);

namespace Nbg\OrderComment\Model;

/**
 * Reusable sanitizer for user-provided text values across Nbg modules.
 */
class Sanitizer
{
    /**
     * Sanitize a free-text value.
     * - Trim whitespace
     * - Strip control characters (except tab/newline/CR)
     * - Enforce max length
     */
    public function sanitize(string $value, int $maxLength = 2000): string
    {
        $value = trim($value);
        $value = (string)preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value);
        if ($maxLength > 0) {
            if (function_exists('mb_substr')) {
                $value = mb_substr($value, 0, $maxLength);
            } else {
                $value = substr($value, 0, $maxLength);
            }
        }
        return $value;
    }
}

