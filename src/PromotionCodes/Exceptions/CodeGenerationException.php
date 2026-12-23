<?php

declare(strict_types=1);

namespace Marktic\Promotion\PromotionCodes\Exceptions;

use Marktic\Promotion\Base\Exceptions\PromotionException;

class CodeGenerationException extends PromotionException
{
    public static function notEnoughCodes(int $length): self
    {
        return new self(\sprintf('Not enough free codes with a length of %d. Use a longer code.', $length));
    }
}
