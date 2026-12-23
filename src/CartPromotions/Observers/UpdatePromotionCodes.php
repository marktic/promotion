<?php

declare(strict_types=1);

namespace Marktic\Promotion\CartPromotions\Observers;

use Marktic\Promotion\GiftProducts\Actions\Promotion\CreatePromotionForGiftProduct;
use Marktic\Promotion\CartPromotions\Models\CartPromotion;
use Marktic\Promotion\CartPromotions\Models\Types\CouponCode;
use Marktic\Promotion\PromotionCodes\Models\PromotionCode;
use Marktic\Promotion\Utility\PromotionModels;

class UpdatePromotionCodes
{
    /**
     * @var CartPromotion
     */
    protected $cartPromotion;

    public function __construct($cartPromotion)
    {
        $this->cartPromotion = $cartPromotion;
    }

    public static function for($cartPromotion): void
    {
        $observer = new self($cartPromotion);
        $observer->execute();
    }

    /**
     * @return void
     */
    protected function execute()
    {
        if (CouponCode::NAME !== $this->cartPromotion->getType()) {
            return;
        }

        $code = $this->cartPromotion->getCode();
        if (empty($code) || CreatePromotionForGiftProduct::isInternalCode($code)) {
            return;
        }

        $codes = $this->cartPromotion->getPromotionCodes();
        $count = $codes->count();
        if ($count > 1) {
            return;
        }
        if (0 == $count) {
            $this->createFromPromotion($codes);

            return;
        }

        // Only one code
        $this->updateFromPromotion($codes->current());
    }

    protected function createFromPromotion(array|\Nip\Records\Collections\Collection $codes): void
    {
        if ($this->isCodeOfAnotherPromotion()) {
            return;
        }

        $code = PromotionModels::promotionCodes()->getNew();
        $code->populateFromPromotion($this->cartPromotion);
        $this->copyDataFromPromotion($code);
        $code->insert();

        $codes->add($code);
    }

    /**
     * @param PromotionCode $code
     */
    protected function updateFromPromotion($code): void
    {
        // The code was edited on its own, so it no longer follows the promotion.
        if ($this->cartPromotion->getOriginal('code') != $code->getPropertyRaw('code')) {
            return;
        }

        if ($this->isCodeOfAnotherPromotion()) {
            return;
        }

        $this->copyDataFromPromotion($code);
        $code->save();
    }

    protected function isCodeOfAnotherPromotion(): bool
    {
        $existing = PromotionModels::promotionCodes()->findOneByCode($this->cartPromotion->getCode());

        return null !== $existing && $existing->getPromotionId() !== $this->cartPromotion->getId();
    }

    protected function copyDataFromPromotion(PromotionCode $code): void
    {
        $fields = ['code', 'usage_limit', 'valid_from', 'valid_to'];
        foreach ($fields as $field) {
            $code->set($field, $this->cartPromotion->get($field));
        }
    }
}
