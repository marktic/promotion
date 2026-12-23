<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Admin;

use Marktic\Promotion\Bundle\Controllers\Behaviours\ManagesPromotionChild;
use Marktic\Promotion\Bundle\Forms\Admin\PromotionActions\BaseForm;
use Marktic\Promotion\Bundle\Forms\Admin\PromotionActions\FixedDiscountForm;
use Marktic\Promotion\Bundle\Forms\Admin\PromotionActions\FixedPriceForm;
use Marktic\Promotion\Bundle\Forms\Admin\PromotionActions\PercentageDiscountForm;
use Marktic\Promotion\CartPromotions\Models\CartPromotion;
use Marktic\Promotion\PromotionActions\Commands\FixedDiscountActionCommand;
use Marktic\Promotion\PromotionActions\Commands\FixedPriceActionCommand;
use Marktic\Promotion\PromotionActions\Commands\PercentageDiscountActionCommand;
use Marktic\Promotion\PromotionActions\Models\PromotionAction;

/**
 * @method CartPromotion getModelFromRequest()
 */
trait MktPromotionActionsControllerTrait
{
    use AbstractControllerTrait;
    use ManagesPromotionChild;

    /**
     * @param PromotionAction $model
     */
    protected function getModelFormClass($model, $action = null): string
    {
        return match ($model->getType()) {
            PercentageDiscountActionCommand::NAME => PercentageDiscountForm::class,
            FixedDiscountActionCommand::NAME => FixedDiscountForm::class,
            FixedPriceActionCommand::NAME => FixedPriceForm::class,
            default => BaseForm::class,
        };
    }
}
