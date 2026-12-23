<?php

declare(strict_types=1);

namespace Marktic\Promotion\PromotionCodes\Models;

use Marktic\Promotion\Base\Queries\ExactStringCondition;
use Marktic\Promotion\Base\Models\Behaviours\HasPromotion\RepositoryHasPromotion;
use Marktic\Promotion\Base\Models\Behaviours\Timestampable\TimestampableManagerTrait;
use Marktic\Promotion\Utility\PackageConfig;
use Marktic\Promotion\Utility\PromotionModels;
use Nip\Records\AbstractModels\Record;

trait PromotionCodesTrait
{
    use RepositoryHasPromotion;
    use TimestampableManagerTrait;

    public function findOneByCode(string $code): PromotionCodeInterface|Record|null
    {
        $record = $this->findOneByExactCode($code);
        if (null !== $record || !is_numeric($code)) {
            return $record;
        }

        // The ORM saves numeric codes as numbers: '007' is in the table as '7'.
        $number = 0 + trim($code);

        return is_finite($number) ? $this->findOneByExactCode((string) $number) : null;
    }

    protected function findOneByExactCode(string $code): PromotionCodeInterface|Record|null
    {
        return $this->findOneByParams(['where' => [new ExactStringCondition('code', $code)]]) ?: null;
    }

    protected function initRelations(): void
    {
        parent::initRelations();
        $this->initRelationsTrait();
    }

    protected function initRelationsTrait(): void
    {
        $this->initRelationsPromotion();
    }

    protected function generateTable(): string
    {
        return PackageConfig::tableName(PromotionModels::PROMOTION_CODES, PromotionCodes::TABLE);
    }
}
