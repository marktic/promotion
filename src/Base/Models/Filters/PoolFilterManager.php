<?php

declare(strict_types=1);

namespace Marktic\Promotion\Base\Models\Filters;

use Nip\Records\Filters\FilterManager;

/**
 * Filters the records by the pool they belong to.
 */
class PoolFilterManager extends FilterManager
{
    /**
     * @return void
     */
    public function init(): void
    {
        parent::init();

        foreach (['pool', 'pool_id'] as $field) {
            $this->addFilter(
                $this->newFilter('Column\BasicFilter')->setField($field)
            );
        }
    }
}
