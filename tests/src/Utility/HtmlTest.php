<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\Utility;

use Marktic\Promotion\Tests\AbstractTest;
use Marktic\Promotion\Utility\Html;

class HtmlTest extends AbstractTest
{
    public function testEscape(): void
    {
        self::assertSame('&lt;b&gt;&quot;x&quot;&lt;/b&gt;', Html::escape('<b>"x"</b>'));
        self::assertSame('', Html::escape(null));
        self::assertSame('10', Html::escape(10));
    }

    public function testEscapeKeepsValuesEncodedByTheForms(): void
    {
        self::assertSame('Tom &amp; Jerry', Html::escape('Tom &amp; Jerry'));
    }
}
