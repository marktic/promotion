<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Behaviours;

use Nip\Controllers\Response\ResponsePayload;
use Nip\Records\Record;
use Nip\Utility\Url;

/**
 * For the records that belong to a promotion: actions, codes and rules.
 */
trait ManagesPromotionChild
{
    use ChecksPoolAccess;

    public function edit(): void
    {
        $item = $this->getModelFromRequest();
        $this->setAfterUrl(
            'after-edit',
            Url::copyQuery($item->compileURL('edit'), [ResponsePayload::REQUEST_PARAM_FORMAT], $this->getRequest())
        );
        parent::edit();
    }

    /**
     * @param Record $item
     *
     * @return bool
     */
    protected function checkItemAccess($item)
    {
        $promotion = $item->getPromotion();
        if (null === $this->checkAndSetForeignModelInRequest($promotion)) {
            return false;
        }

        return false !== $this->checkPoolAccess($promotion->getPromotionPool());
    }
}
