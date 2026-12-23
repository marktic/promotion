<?php

declare(strict_types=1);

namespace Marktic\Promotion\Utility;

/**
 * Keeps out the codes that the ORM cannot save or find correctly.
 */
class PromotionCodeFilter
{
    /**
     * They break the duplicate check that the ORM runs before saving a new record, because it does not escape them.
     */
    protected const FORBIDDEN_CHARACTERS = ["'", '\\', '?'];

    public static function clean(string $code): string
    {
        return str_replace(self::FORBIDDEN_CHARACTERS, '', $code);
    }

    public static function hasForbiddenCharacters(string $code): bool
    {
        return self::clean($code) !== $code;
    }

    /**
     * The database compares such a code as a number, so '20' also finds '20OFF'.
     */
    public static function isNumeric(string $code): bool
    {
        return is_numeric(trim($code));
    }
}
