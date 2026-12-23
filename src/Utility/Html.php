<?php

declare(strict_types=1);

namespace Marktic\Promotion\Utility;

class Html
{
    /**
     * Values saved through the forms are already encoded, so existing entities are not encoded twice.
     */
    public static function escape(string|int|float|\Stringable|null $value): string
    {
        return htmlspecialchars((string) $value, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8', false);
    }
}
