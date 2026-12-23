<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Behaviours;

/**
 * Loads the pool named in the request, and checks the access to it, before the action runs.
 */
trait HasPoolRequest
{
    use ChecksPoolAccess;

    protected function forwardToPoolIndex(): void
    {
        $this->forward('poolIndex');
    }

    protected function parseRequest(): void
    {
        $this->parseRequestForPool();
        parent::parseRequest();
    }

    protected function parseRequestForPool(): void
    {
        $pool = $this->getRequest()->get('pool');
        if (!empty($pool)) {
            $this->checkForeignModelFromRequest($pool, 'pool_id');
        }

        if ($this->getRequest()->get('id')) {
            $this->getModelFromRequest();
        }
    }
}
