<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\Utility;

use Marktic\Promotion\Tests\AbstractTest;
use Marktic\Promotion\Utility\PromotionCodeFilter;
use PHPUnit\Framework\Attributes\DataProvider;

class PromotionCodeFilterTest extends AbstractTest
{
    public function testClean(): void
    {
        self::assertSame('OBrien', PromotionCodeFilter::clean("O'Bri\\en?"));
        self::assertSame('SUMMER-20 & more', PromotionCodeFilter::clean('SUMMER-20 & more'));
    }

    #[DataProvider('data_isNumeric')]
    public function testIsNumeric(string $code, bool $expected): void
    {
        self::assertSame($expected, PromotionCodeFilter::isNumeric($code));
    }

    public static function data_isNumeric(): array
    {
        return [['20', true], [' 007 ', true], ['1E5', true], ['20OFF', false], ['20-26', false]];
    }
}
