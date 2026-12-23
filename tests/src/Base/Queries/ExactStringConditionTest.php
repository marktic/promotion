<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\Base\Queries;

use Marktic\Promotion\Base\Queries\AnyCondition;
use Marktic\Promotion\Base\Queries\ExactStringCondition;
use Marktic\Promotion\Tests\AbstractTest;
use Nip\Database\Query\Select;
use PHPUnit\Framework\Attributes\DataProvider;

class ExactStringConditionTest extends AbstractTest
{
    #[DataProvider('data_getString')]
    public function testGetString(string $value, string $expected): void
    {
        $condition = new ExactStringCondition('code', $value);
        $condition->setQuery($this->createQuery());

        self::assertSame($expected, $condition->getString());
    }

    public static function data_getString(): array
    {
        return [
            'numbers stay strings' => ['0', "`code` = '0'"],
            'leading zeros are kept' => ['007', "`code` = '007'"],
            'floats stay strings' => ['8E878030', "`code` = '8E878030'"],
            'quotes are escaped' => ["x' OR '1'='1", "`code` = 'x\\' OR \\'1\\'=\\'1'"],
            'question marks are kept' => ['WHY?', "`code` = 'WHY?'"],
        ];
    }

    public function testAnyCondition(): void
    {
        $condition = new AnyCondition([
            [new ExactStringCondition('code', 'A')],
            [new ExactStringCondition('pool', 'races'), new ExactStringCondition('pool_id', '1')],
        ]);
        $condition->setQuery($this->createQuery());

        self::assertSame(
            "((`code` = 'A') OR (`pool` = 'races' AND `pool_id` = '1'))",
            $condition->getString()
        );
    }

    protected function createQuery(): Select
    {
        $adapter = \Mockery::mock();
        $adapter->shouldReceive('cleanData')->andReturnUsing(static fn ($value) => addslashes($value));

        $connection = \Mockery::mock(\Nip\Database\Connections\Connection::class)->makePartial();
        $connection->shouldReceive('getAdapter')->andReturn($adapter);

        $query = new Select();
        $query->setManager($connection);

        return $query;
    }
}
