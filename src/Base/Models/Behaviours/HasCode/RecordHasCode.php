<?php

declare(strict_types=1);

namespace Marktic\Promotion\Base\Models\Behaviours\HasCode;

use Marktic\Promotion\Utility\PromotionCodeFilter;

trait RecordHasCode
{
    protected ?string $code = null;

    /**
     * @return string
     */
    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): void
    {
        $this->code = $code;
    }

    public function save()
    {
        $this->filterCode();

        return parent::save();
    }

    public function saveRecord()
    {
        $this->filterCode();

        return parent::saveRecord();
    }

    /**
     * Codes that are already in the database stay as they are.
     */
    protected function filterCode(): void
    {
        $code = $this->getCode();
        if (null === $code || ($this->hasPrimaryKey() && $code === $this->getOriginal('code'))) {
            return;
        }

        $this->setCode(PromotionCodeFilter::clean($code));
    }
}
