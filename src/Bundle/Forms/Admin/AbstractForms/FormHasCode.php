<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Forms\Admin\AbstractForms;

use Marktic\Promotion\Utility\PromotionModels;
use Marktic\Promotion\Promotions\Models\PromotionInterface;
use Marktic\Promotion\PromotionCodes\Generator\Codes\UniqueCodeGenerator;

trait FormHasCode
{
    protected function initCode(): void
    {
        $this->addInput('code', translator()->trans('code'), false);
    }

    protected function validateCode(): void
    {
        $codeElement = $this->getElement('code');
        if (!\is_object($codeElement) || $codeElement->isError() || false === $codeElement->hasValue()) {
            return;
        }

        $code = (string) $codeElement->getValue();
        $model = $this->getModel();
        $model->setPropertyValue('code', $code);
        if ($model->exists() || ($model instanceof PromotionInterface && $this->isCodeOfAnotherPromotion($code))) {
            $codeElement->addError($this->getModelMessage('code.exists'));
        }
    }

    protected function isCodeOfAnotherPromotion(string $code): bool
    {
        $existing = PromotionModels::promotionCodes()->findOneByCode($code);

        return null !== $existing && $existing->getPromotionId() !== $this->getModel()->getId();
    }

    public function saveToModelCode(): void
    {
        if (false === empty($this->getModel()->getCode())) {
            return;
        }
        $this->getModel()->setCode(
            UniqueCodeGenerator::oneFor()
        );
    }
}
