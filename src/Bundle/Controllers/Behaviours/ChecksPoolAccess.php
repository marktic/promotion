<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Behaviours;

use Nip\Records\Record;

/**
 * A record is accessible only if the pool it belongs to is accessible.
 */
trait ChecksPoolAccess
{
    /**
     * @param Record $item
     *
     * @return bool
     */
    protected function checkItemAccess($item)
    {
        return false !== $this->checkPoolAccess($item->getPromotionPool());
    }

    /**
     * @param Record $pool
     *
     * @return bool
     */
    protected function checkPoolAccess($pool)
    {
        return null !== $this->checkAndSetForeignModelInRequest($pool);
    }
}
