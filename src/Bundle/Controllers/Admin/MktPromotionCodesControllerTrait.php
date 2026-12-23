<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Admin;

use Marktic\Promotion\Bundle\Controllers\Behaviours\ManagesPromotionChild;
use Marktic\Promotion\Bundle\Forms\Admin\PromotionCodes\BaseForm;
use Marktic\Promotion\CartPromotions\Models\CartPromotion;

/**
 * @method CartPromotion getModelFromRequest()
 */
trait MktPromotionCodesControllerTrait
{
    use AbstractControllerTrait;
    use ManagesPromotionChild;

    protected function getModelFormClass($model, $action = null): string
    {
        return BaseForm::class;
    }
}
