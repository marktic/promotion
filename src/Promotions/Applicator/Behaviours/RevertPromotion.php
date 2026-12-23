<?php

declare(strict_types=1);

namespace Marktic\Promotion\Promotions\Applicator\Behaviours;

use Marktic\Promotion\Promotions\Applicator\DataObjects\RevertPromotionRequest;
use Marktic\Promotion\Promotions\Models\PromotionInterface;
use Marktic\Promotion\PromotionSubjects\Models\PromotionSubjectInterface;

trait RevertPromotion
{
    public function revertFor(PromotionSubjectInterface $subject, PromotionInterface $promotion): void
    {
        $request = $this->createRequest(RevertPromotionRequest::class, $subject, $promotion);
        $this->revert($request);
    }

    public function revert(RevertPromotionRequest $applyPromotionRequest): void
    {
        $requests = $this->unpackRequest($applyPromotionRequest);
        foreach ($requests as $request) {
            $this->revertActions($request);
            $this->revertPromotion($request);
        }
    }

    protected function revertActions(RevertPromotionRequest $applyPromotionRequest): void
    {
        $promotion = $applyPromotionRequest->getPromotion();

        foreach ($promotion->getPromotionActions() as $action) {
            $this
                ->getActionCommandFor($action)
                ->revert($applyPromotionRequest->getSubject(), (array) $action->getConfiguration(), $promotion);
        }
    }

    protected function revertPromotion(RevertPromotionRequest $applyPromotionRequest): void
    {
        if (0 === $this->revertPromotionSessions($applyPromotionRequest)) {
            return;
        }

        $this->revertPromotionCount($applyPromotionRequest);
        $this->revertPromotionCode($applyPromotionRequest);
    }

    /**
     * @return int the number of removed sessions
     */
    protected function revertPromotionSessions(RevertPromotionRequest $applyPromotionRequest): int
    {
        $promotionId = $applyPromotionRequest->getPromotion()->getId();
        $promotionSessions = $applyPromotionRequest->getSubject()->getPromotionSessions();

        $removed = 0;
        foreach ($promotionSessions->all() as $key => $promotionSession) {
            if ($promotionSession->getPromotionId() === $promotionId) {
                $promotionSessions->offsetUnset($key);
                $promotionSession->delete();
                ++$removed;
            }
        }

        return $removed;
    }

    protected function revertPromotionCount(RevertPromotionRequest $applyPromotionRequest): void
    {
        $promotion = $applyPromotionRequest->getPromotion();
        $promotion->decrementUsed();
        $promotion->save();
    }

    protected function revertPromotionCode(RevertPromotionRequest $applyPromotionRequest): void
    {
        if ($applyPromotionRequest->hasPromotionCode()) {
            $promotionCode = $applyPromotionRequest->getPromotionCode();
            $promotionCode->decrementUsed();
            $promotionCode->save();
        }
    }
}
