<?php

declare(strict_types=1);

namespace Marktic\Promotion\Base\Models\Traits;

use Marktic\Promotion\Base\Queries\AnyCondition;
use Marktic\Promotion\Base\Queries\ExactStringCondition;
use Nip\Records\AbstractModels\Record;

/**
 * The ORM checks for duplicates before each save and puts the values in that query without escaping them.
 */
trait HasEscapedUniqueLookup
{
    /**
     * @return Record|false|null
     */
    public function exists(Record $item)
    {
        $groups = [];
        foreach ($this->getUniqueFields() ?? [] as $fields) {
            $groups[] = array_map(
                static fn (string $field) => new ExactStringCondition($field, (string) $item->{$field}),
                array_values($fields)
            );
        }
        if ([] === $groups) {
            return false;
        }

        $where = [new AnyCondition($groups)];
        if ($item->getPrimaryKey()) {
            $where[] = [$this->getPrimaryKey() . ' != ?', $item->getPrimaryKey()];
        }

        return $this->findOneByParams(['where' => $where]);
    }
}
