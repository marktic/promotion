<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\PromotionCodes\Models;

use Marktic\Promotion\Base\Queries\ExactStringCondition;
use Marktic\Promotion\PromotionCodes\Models\PromotionCode;
use Marktic\Promotion\PromotionCodes\Models\PromotionCodes;
use Marktic\Promotion\Tests\AbstractTest;
use PHPUnit\Framework\Attributes\DataProvider;

class FindOneByCodeTest extends AbstractTest
{
    #[DataProvider('data_findOneByCode')]
    public function testFindOneByCode(string $code, array $searched): void
    {
        $values = [];
        $repository = \Mockery::mock(PromotionCodes::class)->makePartial();
        $repository->shouldReceive('findOneByParams')->andReturnUsing(
            function (array $params) use (&$values) {
                $values[] = $this->valueOf($params['where'][0]);

                return null;
            }
        );

        self::assertNull($repository->findOneByCode($code));
        self::assertSame($searched, $values);
    }

    public static function data_findOneByCode(): array
    {
        return [
            'text' => ['SUMMER', ['SUMMER']],
            'number saved by the ORM without zeros' => ['007', ['007', '7']],
            'too big for a number' => ['1E999', ['1E999']],
        ];
    }

    public function testTheExactCodeWins(): void
    {
        $code = new PromotionCode();
        $repository = \Mockery::mock(PromotionCodes::class)->makePartial();
        $repository->shouldReceive('findOneByParams')->once()->andReturn($code);

        self::assertSame($code, $repository->findOneByCode('007'));
    }

    private function valueOf(ExactStringCondition $condition): string
    {
        return (new \ReflectionProperty($condition, 'value'))->getValue($condition);
    }
}
