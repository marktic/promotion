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

    /**
     * The database compares a numeric input as a number, so '4' finds the uuid '4d38…'.
     */
    protected function findItemFromRequest($request = false, $key = false)
    {
        $item = parent::findItemFromRequest($request, $key);
        if (false !== $key || !\is_object($item)) {
            return $item;
        }

        $uuid = (string) $this->getItemValueFromRequest($request, 'uuid');

        return 0 === strcasecmp($uuid, (string) $item->getUuid()) ? $item : null;
    }
}
