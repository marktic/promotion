<?php

declare(strict_types=1);

namespace Marktic\Promotion\Base\Queries;

use Nip\Database\Query\Condition\Condition;

/**
 * Matches when at least one group of conditions matches. The conditions inside a group must all match.
 */
class AnyCondition extends Condition
{
    /**
     * @param Condition[][] $groups
     */
    public function __construct(protected array $groups)
    {
        parent::__construct('');
    }

    public function getString(): string
    {
        $groups = array_map(
            static fn (array $group): string => '(' . implode(
                ' AND ',
                array_map(static fn (Condition $condition): string => $condition->getString(), $group)
            ) . ')',
            $this->groups
        );

        return '(' . implode(' OR ', $groups) . ')';
    }

    public function setQuery($query): static
    {
        $this->_query = $query;
        foreach ($this->groups as $group) {
            foreach ($group as $condition) {
                $condition->setQuery($query);
            }
        }

        return $this;
    }
}
