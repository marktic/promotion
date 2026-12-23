<?php

declare(strict_types=1);

namespace Marktic\Promotion\GiftProducts\Actions\Promotion;

use Bytic\Actions\Action;
use Bytic\Actions\Behaviours\HasSubject\HasSubject;
use Marktic\Promotion\CartPromotions\Models\CartPromotion;
use Marktic\Promotion\CartPromotions\Models\CartPromotions;
use Marktic\Promotion\CartPromotions\Models\Types\CouponCode;
use Marktic\Promotion\GiftProducts\Models\GiftProduct;
use Marktic\Promotion\Utility\PromotionFactories;
use Marktic\Promotion\Utility\PromotionModels;

/**
 * @method GiftProduct getSubject()
 */
class CreatePromotionForGiftProduct extends Action
{
    public const CODE_PREFIX = 'gift-';
    protected const CODE_PATTERN = '^' . self::CODE_PREFIX . '[0-9a-f]{32}$';
    public const PROMOTION_OPTION_GIFT_ID = 'gift_product_id';

    use HasSubject;


    public function handle()
    {
        $promotion = $this->findPromotion();
        if ($promotion) {
            return $promotion;
        }
        $promotion = $this->createNewPromotion();
        return $promotion;
    }

    /**
     * The promotion of a gift product gives a full discount and is only used through the codes of its gift cards.
     * Its own code must never be redeemable. Older ones can also be computed from the product id.
     */
    public static function isInternalCode(?string $code): bool
    {
        return 1 === preg_match('/' . self::CODE_PATTERN . '/iD', trim((string) $code));
    }

    /**
     * The code is random, so the promotion is found through the gift cards of the product that already use it.
     */
    protected function findPromotion()
    {
        $cardsTable = PromotionModels::giftCards()->getTable();
        $promotionRepository = PromotionModels::promotions();
        $promotion = $promotionRepository->findOneByParams(
            [
                'where' => [
                    ['pool = ?', $this->getSubject()->getPool()],
                    ['pool_id = ?', $this->getSubject()->getPoolId()],
                    ['code REGEXP ?', self::CODE_PATTERN],
                    ["id IN (SELECT promotion_id FROM `$cardsTable` WHERE product_id = ?)", $this->getSubject()->id],
                ],
                'order' => [['id', 'ASC']],
            ]
        );
        return $promotion;
    }

    protected function createNewPromotion()
    {
        $promotion = $this->createNewPromotionRecord();
        $this->createNewPromotionAction($promotion);
        $this->createNewPromotionFilters($promotion);
        return $promotion;
    }

    protected function createNewPromotionRecord()
    {
        /** @var CartPromotion $promotion */
        $promotion = PromotionModels::promotions()->getNew();
        $promotion->setPool($this->getSubject()->getPool());
        $promotion->setPoolId($this->getSubject()->getPoolId());
        $promotion->setCode(self::generateCode());
        $promotion->setType(CouponCode::NAME);
        $promotion->setUsageLimit(999);
        $promotion->setName(
            $this->getSubject()->getManager()->getLabel('title.singular')
            . ' '
            . $this->getSubject()->getName()
        );
        $promotion->setOption(static::PROMOTION_OPTION_GIFT_ID, $this->getSubject()->id);
        $promotion->save();
        return $promotion;
    }

    protected static function generateCode(): string
    {
        return self::CODE_PREFIX . bin2hex(random_bytes(16));
    }

    protected function createNewPromotionAction(CartPromotion $promotion)
    {
        $promotionAction = PromotionFactories::actions()->createPercentageDiscount(100);

        $actionsRelations = $promotion->getRelation(CartPromotions::RELATION_ACTIONS);
        $actions = $actionsRelations->getResults();
        $actions->add($promotionAction);
        $actionsRelations->save();
    }

    protected function createNewPromotionFilters(CartPromotion $promotion)
    {
    }
}

