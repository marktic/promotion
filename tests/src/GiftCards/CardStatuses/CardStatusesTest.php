<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\GiftCards\CardStatuses;

use Marktic\Promotion\GiftCards\CardStatuses\Draft;
use Marktic\Promotion\GiftCards\CardStatuses\Issued;
use Marktic\Promotion\GiftCards\CardStatuses\Used;
use Marktic\Promotion\GiftCards\CardStatuses\Voided;
use Marktic\Promotion\Tests\AbstractTest;

class CardStatusesTest extends AbstractTest
{
    /**
     * The database column is an enum with these values.
     */
    public function testNames(): void
    {
        self::assertSame(
            ['draft', 'issued', 'used', 'voided'],
            [Draft::NAME, Issued::NAME, Used::NAME, Voided::NAME]
        );
    }
}
