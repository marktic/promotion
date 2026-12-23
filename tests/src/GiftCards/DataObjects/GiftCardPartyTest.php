<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\GiftCards\DataObjects;

use Marktic\Promotion\GiftCards\DataObjects\GiftCardParty;
use Marktic\Promotion\Tests\AbstractTest;

class GiftCardPartyTest extends AbstractTest
{
    public function testToHTMLEscapesTheValues(): void
    {
        $html = GiftCardParty::from([
            'first_name' => '<script>alert(1)</script>',
            'email' => '"onmouseover="alert(1)',
        ])->toHTML();

        self::assertStringNotContainsString('<script>', $html);
        self::assertStringNotContainsString('"onmouseover', $html);
    }

    public function testToHTMLKeepsValuesEncodedByTheForms(): void
    {
        $html = GiftCardParty::from(['first_name' => 'Tom &amp; Jerry'])->toHTML();

        self::assertStringContainsString('<strong>Tom &amp; Jerry</strong>', $html);
    }
}
