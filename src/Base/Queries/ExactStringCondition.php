<?php

declare(strict_types=1);

namespace Marktic\Promotion\Base\Queries;

use Nip\Database\Query\Condition\Condition;

/**
 * Compares a text column with a value that is always sent to the database as a quoted string.
 *
 * The default condition sends numeric looking strings as numbers. MySQL then casts the column to a number too,
 * so `code = 0` matches every code that does not start with a digit.
 */
class ExactStringCondition extends Condition
{
    public function __construct(protected string $column, protected string $value)
    {
        parent::__construct($column);
    }

    public function getString(): string
    {
        $value = $this->getQuery()->getManager()->getAdapter()->cleanData($this->value);

        return \sprintf("`%s` = '%s'", $this->column, $value);
    }

    public function setQuery($query): static
    {
        $this->_query = $query;

        return $this;
    }
}
