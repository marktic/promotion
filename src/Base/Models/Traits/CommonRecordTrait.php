<?php

declare(strict_types=1);

namespace Marktic\Promotion\Base\Models\Traits;

use ByTIC\Records\Behaviors\HasForms\HasFormsRecordTrait;

/**
 * Trait CommonRecordTrait.
 */
trait CommonRecordTrait
{
    use HasFormsRecordTrait;

    /**
     * Declared abstract by the ORM, which never calls it on a record.
     */
    public function getRegistry()
    {
        return null;
    }
}
