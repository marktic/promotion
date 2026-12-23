<?php

declare(strict_types=1);

namespace Marktic\Promotion\PromotionRules\Conditions;

use Marktic\Promotion\Base\Configurations\ModelConfiguration;
use Nip\Utility\EncodedHtmlString;

trait DescribesConfiguration
{
    public function describeConfiguration(ModelConfiguration $configuration): string
    {
        $badges = [];
        foreach ($configuration->toArray() as $name => $value) {
            $badges[] = \sprintf(
                '<span class="badge bg-secondary"><strong class="text-uppercase">%s</strong>: %s</span>',
                EncodedHtmlString::encode($name, false),
                EncodedHtmlString::encode(print_r($value, true), false)
            );
        }

        return implode(' | ', $badges);
    }
}
