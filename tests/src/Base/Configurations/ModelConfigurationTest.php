<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\Base\Configurations;

use Marktic\Promotion\Base\Configurations\ModelConfiguration;
use Marktic\Promotion\PromotionActions\Models\PromotionAction;
use Marktic\Promotion\Tests\AbstractTest;

class ModelConfigurationTest extends AbstractTest
{
    public function testValueWithoutCurrencyUsesTheBaseKey(): void
    {
        $configuration = $this->createConfiguration([]);
        $configuration->setWithCurrency('amount', 10);

        self::assertSame(['amount' => 10], $configuration->toArray());
        self::assertSame(10, $configuration->getWithCurrency('amount'));
        self::assertSame(10, $configuration->getWithCurrency('amount', 'EUR'));
    }

    public function testValueWithCurrency(): void
    {
        $configuration = $this->createConfiguration(['amount' => 10]);
        $configuration->setWithCurrency('amount', 20, 'EUR');

        self::assertSame(20, $configuration->getWithCurrency('amount', 'EUR'));
        self::assertSame(10, $configuration->getWithCurrency('amount', 'RON'));
    }

    public function testReadsValuesSavedUnderAnEmptyCurrency(): void
    {
        $configuration = $this->createConfiguration(['amount_c' => ['' => 7]]);

        self::assertSame(7, $configuration->getWithCurrency('amount'));
    }

    /**
     * The configuration reports its changes to a record, so it cannot be changed without one.
     */
    protected function createConfiguration(array $values): ModelConfiguration
    {
        $action = new PromotionAction();
        $action->setConfiguration($values);

        return $action->getConfiguration();
    }
}
