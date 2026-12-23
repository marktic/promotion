<?php

declare(strict_types=1);

namespace Marktic\Promotion\PromotionSubjects\Models;

use Marktic\Promotion\Base\Models\Behaviours\HasId\RecordHasId;
use Marktic\Promotion\Promotions\Models\PromotionInterface;
use Nip\Records\Collections\Collection;
use Nip\Records\Relations\Relation;

/**
 * @method Relation getRelation($name)
 */
trait PromotionSubjectRecordTrait
{
    use RecordHasId;

    public function hasPromotion(PromotionInterface $promotion): bool
    {
        foreach ($this->getPromotionSessions() as $session) {
            if ($session->getPromotionId() === $promotion->getId()) {
                return true;
            }
        }

        return false;
    }

    public function getPromotions(): Collection
    {
        return $this->getPromotionSessions()->loadRelation('Promotion');
    }

    public function getPromotionSessions(): Collection|null
    {
        return $this->getRelation('PromotionSessions')->getResults();
    }

    public function addPromotion(PromotionInterface $promotion): void
    {
    }

    public function removePromotion(PromotionInterface $promotion): void
    {
    }
}
