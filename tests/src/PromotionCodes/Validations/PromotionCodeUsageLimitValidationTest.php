<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\PromotionCodes\Validations;

use PHPUnit\Framework\Attributes\DataProvider;
use Marktic\Promotion\PromotionCodes\Models\PromotionCode;
use Marktic\Promotion\PromotionCodes\Validations\PromotionCodeValidationUsageLimitValidation;

class PromotionCodeUsageLimitValidationTest extends AbstractValidationTest
{
    #[DataProvider('data_is_eligible')]
    public function testCodeIsEligible($used, $limit, $result): void
    {
        $code = $this->generateCode($used, $limit);
        $this->assertChecker($code, $result);
    }

    protected function generateCode($used = null, $limit = 10): PromotionCode
    {
        $code = new PromotionCode();

        $code->fill([
            'used' => $used,
            'usage_limit' => $limit,
        ]);

        return $code;
    }

    public static function data_is_eligible(): array
    {
        return [
            [null, null, true],
            [null, 9, true],
            ['0', 9, true],
            [9, null, true],
            [9, 10, true],
            ['0', '0', false],
            [9, 9, false],
            [10, 9, false],
        ];
    }

    protected function checkerClass(): string
    {
        return PromotionCodeValidationUsageLimitValidation::class;
    }
}
