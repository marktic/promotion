<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Admin;

use Marktic\Promotion\GiftCards\Models\GiftCard;
use Marktic\Promotion\Bundle\Controllers\Behaviours\FindsGiftCardByUuid;
use Marktic\Promotion\Bundle\Controllers\Behaviours\HasPoolRequest;
use ByTIC\Controllers\Behaviors\Models\HasModelLister;
use Marktic\Promotion\Bundle\Forms\Admin\GiftCards\DetailsForm;
use Marktic\Promotion\GiftCards\Actions\GeneratePromotionForGiftCard;
use Marktic\Promotion\GiftCards\Exceptions\PromotionCode\PromotionCodeGenerationException;
use Marktic\Promotion\Utility\PromotionServices;

/**
 * @method GiftCard getModelFromRequest()
 */
trait MktPromotionsGiftCardsControllerControllerTrait
{
    use AbstractControllerTrait;
    use HasModelLister;
    use FindsGiftCardByUuid;
    use HasPoolRequest;

    public function poolIndex(): void
    {
        $this->doModelsListing();

        $this->payload()->with([
            'pool' => $this->getRequest()->get('pool'),
            'pool_id' => $this->getRequest()->get('pool_id'),
            'actionCommands' => PromotionServices::actionCommands()->all(),
        ]);
    }

    public function view()
    {
        parent::view();

        $giftCard = $this->getModelFromRequest();

        $this->payload()->with([
            'promotion' => $giftCard->getPromotion(),
            'promotion_code' => $giftCard->getPromotionCode(),
        ]);
    }

    public function createCode()
    {
        $giftCard = $this->getModelFromRequest();

        try {
            GeneratePromotionForGiftCard::for($giftCard)->handle();
            $this->flashRedirect(
                $this->getModelManager()->getMessage('promotion_code.generated'),
                $giftCard->getURL(),
            );
        } catch (PromotionCodeGenerationException $exception) {
            $this->flashRedirect(
                $exception->getMessage(),
                $giftCard->getURL(),
                'error'
            );
        }
    }

    public function addNewModel(): \Nip\Records\AbstractModels\Record
    {
        /** @var GiftCard $item */
        $item = parent::addNewModel();

        $item->setPool($this->getRequest()->get('pool'));
        $item->setPoolId((int)$this->getRequest()->get('pool_id'));

        return $item;
    }

    protected function getModelFormClass($model, $action = null): string
    {
        return DetailsForm::class;
    }
}
