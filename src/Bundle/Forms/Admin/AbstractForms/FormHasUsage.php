<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Forms\Admin\AbstractForms;

use Marktic\Promotion\Utility\PromotionModels;
use Nip\Form\Elements\AbstractElement;

trait FormHasUsage
{
    protected function initUsage(): void
    {
        $this->initUsageLimit();
        $this->initUses();
    }

    protected function initUsageLimit(): void
    {
        $this->addNumber('usage_limit', PromotionModels::promotions()->getLabel('usage_limit'), true);
        $this->getUsageLimitElement()->setAttrib('min', '0');
    }

    protected function initUses(): void
    {
        $this->addNumber('used', translator()->trans('uses'), false);
        $this->getUsedElement()->setAttrib('readonly', 'readonly');
    }

    protected function validateUsageLimit(): void
    {
        $element = $this->getUsageLimitElement();
        if ($element->isError()) {
            return;
        }

        $value = $element->getValue();
        if (!is_numeric($value) || $value < 0) {
            $element->addError($this->getModelMessage('usage_limit.bad'));
        }
    }

    /**
     * The number of uses is only displayed, so a value sent by the browser must not reach the model.
     */
    protected function saveToModelWithoutUses(callable $save): void
    {
        $used = $this->getModel()->getUsed();
        $save();
        $this->getModel()->setUsed($used);
    }

    protected function getUsedElement(): ?AbstractElement
    {
        return $this->getElement('used');
    }

    protected function getUsageLimitElement(): ?AbstractElement
    {
        return $this->getElement('usage_limit');
    }
}
