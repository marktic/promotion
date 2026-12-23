<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\PromotionCodes\Actions;

use Marktic\Promotion\PromotionCodes\Actions\FindAndValidatePromotionCode;
use Marktic\Promotion\PromotionCodes\Exceptions\InvalidPromotionalCode;
use Marktic\Promotion\PromotionCodes\Models\PromotionCode;
use Marktic\Promotion\PromotionCodes\Models\PromotionCodes;
use Marktic\Promotion\Tests\AbstractTest;
use Marktic\Promotion\Tests\Fixtures\Application\Models\PromotionSubjects\PromotionSubject;
use PHPUnit\Framework\Attributes\DataProvider;

class FindSamePromotionCodeTest extends AbstractTest
{
    #[DataProvider('data_codes')]
    public function testTheCodeFoundMustBeTheCodeTyped(string $typed, string $found, bool $accepted): void
    {
        $this->loadFakeTranslator();

        $code = new PromotionCode();
        $code->setCode($found);

        $repository = \Mockery::mock(PromotionCodes::class)->makePartial();
        $repository->shouldReceive('findOneByCode')->andReturn($code);

        if (!$accepted) {
            $this->expectException(InvalidPromotionalCode::class);
        }

        self::assertSame(
            $code,
            (new FindAndValidatePromotionCode($repository))->execute(new PromotionSubject(), $typed)
        );
    }

    public static function data_codes(): array
    {
        return [
            'same code' => ['SUMMER', 'SUMMER', true],
            'other case and spaces' => [' summer ', 'SUMMER', true],
            'number saved without its zeros' => ['007', '7', true],
            'zero matched as a number' => ['0', 'SUMMER', false],
            'zero as a float' => ['0.0', 'SUMMER', false],
            'number at the start of the code' => ['20', '20OFF', false],
        ];
    }
}
