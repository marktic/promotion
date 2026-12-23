<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\GiftProducts\Actions\Promotion;

use Marktic\Promotion\GiftProducts\Actions\Promotion\CreatePromotionForGiftProduct;
use Marktic\Promotion\Tests\AbstractTest;

class CreatePromotionForGiftProductTest extends AbstractTest
{
    public function testIsInternalCode(): void
    {
        $code = CreatePromotionForGiftProduct::CODE_PREFIX . md5('1');

        self::assertTrue(CreatePromotionForGiftProduct::isInternalCode($code));
        self::assertTrue(CreatePromotionForGiftProduct::isInternalCode(strtoupper($code) . ' '));
        self::assertFalse(CreatePromotionForGiftProduct::isInternalCode('gift-2026'));
        self::assertFalse(CreatePromotionForGiftProduct::isInternalCode(null));
    }

    public function testGeneratedCodesAreRandomAndInternal(): void
    {
        $method = new \ReflectionMethod(CreatePromotionForGiftProduct::class, 'generateCode');
        $first = $method->invoke(null);

        self::assertNotSame($first, $method->invoke(null));
        self::assertTrue(CreatePromotionForGiftProduct::isInternalCode($first));
    }
}
