<?php

declare(strict_types=1);

namespace Marktic\Promotion\Base\Models\Behaviours\HasUsage;

trait RecordHasUsage
{
    protected ?int $usage_limit = null;

    protected ?int $used = 0;

    /**
     * @return int
     */
    public function getUsageLimit(): ?int
    {
        return $this->usage_limit;
    }

    public function setUsageLimit(?int $usage_limit): void
    {
        $this->usage_limit = $usage_limit;
    }

    /**
     * @return int
     */
    public function getUsed(): ?int
    {
        return $this->used;
    }

    public function setUsed(?int $used): void
    {
        $this->used = $used;
    }

    public function incrementUsed(): void
    {
        ++$this->used;
    }

    public function decrementUsed(): void
    {
        $this->used = max(0, (int) $this->used - 1);
    }
}
