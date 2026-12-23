<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Admin;

use Marktic\Promotion\Bundle\Controllers\Behaviours\ManagesPromotionChild;
use Marktic\Promotion\Bundle\Forms\Admin\PromotionRules\BaseForm;
use Marktic\Promotion\Bundle\Forms\Admin\PromotionRules\ItemTotalForm;
use Marktic\Promotion\Bundle\Models\PromotionRules\PromotionRule;
use Marktic\Promotion\CartPromotions\Models\CartPromotion;
use Marktic\Promotion\PromotionRules\Conditions\ItemQuantityRuleCondition;

/**
 * @method CartPromotion getModelFromRequest()
 * @method               checkAndSetForeignModelInRequest()
 * @method               setAfterUrl()
 */
trait MktPromotionRulesControllerTrait
{
    use AbstractControllerTrait;
    use ManagesPromotionChild;

    /**
     * @param PromotionRule $model
     * @param string        $action
     */
    protected function getModelFormClass($model, $action = null): string
    {
        if (ItemQuantityRuleCondition::NAME == $model->getType()) {
            return ItemTotalForm::class;
        }

        return BaseForm::class;
    }
}
