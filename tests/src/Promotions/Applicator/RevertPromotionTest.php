<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\Promotions\Applicator;

use Marktic\Promotion\CartPromotions\Models\CartPromotion;
use Marktic\Promotion\PromotionActions\Services\ActionCommandsService;
use Marktic\Promotion\Promotions\Applicator\PromotionApplicator;
use Marktic\Promotion\PromotionSessions\Actions\CreateSessionForPromotionApplication;
use Marktic\Promotion\PromotionSessions\Models\PromotionSession;
use Marktic\Promotion\PromotionSubjects\Models\PromotionSubjectInterface;
use Marktic\Promotion\Tests\AbstractTest;
use Nip\Records\Collections\Collection;

class RevertPromotionTest extends AbstractTest
{
    public function testRemovesTheSessionAndTheUse(): void
    {
        $session = $this->createSession(1);
        $session->shouldReceive('delete')->once();
        $other = $this->createSession(2);
        $other->shouldNotReceive('delete');
        $sessions = new Collection([$session, $other]);

        $promotion = $this->createPromotion(3);
        $promotion->shouldReceive('save')->once();
        $this->revert($sessions, $promotion);

        self::assertSame(2, $promotion->getUsed());
        self::assertSame([$other], array_values($sessions->all()));
    }

    public function testDoesNothingWhenThePromotionWasNotApplied(): void
    {
        $promotion = $this->createPromotion(3);
        $promotion->shouldNotReceive('save');
        $this->revert(new Collection([$this->createSession(2)]), $promotion);

        self::assertSame(3, $promotion->getUsed());
    }

    private function revert(Collection $sessions, CartPromotion $promotion): void
    {
        $subject = \Mockery::mock(PromotionSubjectInterface::class);
        $subject->shouldReceive('getPromotionSessions')->andReturn($sessions);

        $applicator = new PromotionApplicator(
            new ActionCommandsService(),
            \Mockery::mock(CreateSessionForPromotionApplication::class)
        );
        $applicator->revertFor($subject, $promotion);
    }

    private function createPromotion(int $used): CartPromotion
    {
        $promotion = \Mockery::mock(CartPromotion::class)->makePartial();
        $promotion->shouldReceive('getPromotionActions')->andReturn(new Collection());
        $promotion->setId(1);
        $promotion->setUsed($used);

        return $promotion;
    }

    private function createSession(int $promotionId): PromotionSession
    {
        $session = \Mockery::mock(PromotionSession::class)->makePartial();
        $session->shouldReceive('getPromotionId')->andReturn($promotionId);

        return $session;
    }
}
