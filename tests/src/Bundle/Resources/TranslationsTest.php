<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\Bundle\Resources;

use Marktic\Promotion\Tests\AbstractTest;
use PHPUnit\Framework\Attributes\DataProvider;

class TranslationsTest extends AbstractTest
{
    #[DataProvider('data_codes_messages')]
    public function testMessagesUsedByTheCodeExist(string $file, string $key): void
    {
        foreach (['en', 'ro'] as $language) {
            $messages = require PROJECT_BASE_PATH . "/src/Bundle/Resources/lang/$language/$file.php";

            self::assertArrayHasKey($key, $messages, "Missing in $language");
        }
    }

    public static function data_codes_messages(): array
    {
        return [
            ['mkt_promotions_codes', 'mkt_promotion_codes.messages.form.register.dnx'],
            ['mkt_promotions_codes', 'mkt_promotion_codes.messages.form.register.bad-date'],
            ['mkt_promotions_codes', 'mkt_promotion_codes.messages.form.register.bad-count'],
            ['mkt_promotions_codes', 'mkt_promotion_codes.messages.form.code.exists'],
            ['mkt_promotions_codes', 'mkt_promotion_codes.messages.form.code.bad-characters'],
            ['mkt_promotions_codes', 'mkt_promotion_codes.messages.form.code.numeric'],
            ['mkt_promotions', 'mkt_promotions.messages.form.code.exists'],
            ['mkt_promotions', 'mkt_promotions.messages.form.code.bad-characters'],
            ['mkt_promotions', 'mkt_promotions.messages.form.code.numeric'],
            ['mkt_promotions', 'mkt_promotions.messages.form.amount.negative'],
            ['mkt_promotions', 'mkt_promotions.messages.form.usage_limit.bad'],
            ['mkt_promotion-gift_cards', 'mkt_promotion-gift_cards.messages.promotion_code.already_generated'],
            ['mkt_promotion-gift_cards', 'mkt_promotion-gift_cards.messages.promotion_code.status_invalid'],
        ];
    }
}
