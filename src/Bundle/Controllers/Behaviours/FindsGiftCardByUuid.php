<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Behaviours;

/**
 * Gift cards are public by their uuid, never by their id.
 */
trait FindsGiftCardByUuid
{
    protected function getUrlModelKey($key = false)
    {
        if (false === $key) {
            return ['uuid', 'uuid'];
        }

        return parent::getUrlModelKey($key);
    }

    protected function findItemFromRequest($request = false, $key = false)
    {
        if (false !== $key) {
            return parent::findItemFromRequest($request, $key);
        }

        return $this->getModelManager()->findOneByUuid(
            (string) $this->getItemValueFromRequest($request, 'uuid')
        );
    }
}
