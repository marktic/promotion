<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\Base\Models\Behaviours\HasCode;

use Marktic\Promotion\Base\Models\Behaviours\HasCode\RecordHasCode;
use Marktic\Promotion\Tests\AbstractTest;
use PHPUnit\Framework\Attributes\DataProvider;

class RecordHasCodeTest extends AbstractTest
{
    #[DataProvider('data_save')]
    public function testSaveFiltersTheCode(?string $savedCode, string $code, string $expected): void
    {
        $record = new class($savedCode) extends FakeSavedRecord {
            use RecordHasCode;
        };
        $record->setCode($code);
        $record->save();

        self::assertSame($expected, $record->getCode());
    }

    public static function data_save(): array
    {
        return [
            'new record' => [null, "O'Brien", 'OBrien'],
            'changed code' => ['OLD', "O'Brien", 'OBrien'],
            'code that was already saved' => ["O'Brien", "O'Brien", "O'Brien"],
        ];
    }
}

/**
 * The save methods have no return types, like the ones of the ORM records.
 */
class FakeSavedRecord
{
    public function __construct(private readonly ?string $savedCode)
    {
    }

    public function hasPrimaryKey(): bool
    {
        return null !== $this->savedCode;
    }

    public function getOriginal(string $key): ?string
    {
        return $this->savedCode;
    }

    public function save()
    {
        return null;
    }

    public function saveRecord()
    {
        return null;
    }
}
