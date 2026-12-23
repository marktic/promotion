<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Admin;

use Marktic\Promotion\Bundle\Controllers\Behaviours\HasPoolRequest;
use ByTIC\Controllers\Behaviors\Models\HasModelLister;
use Marktic\Promotion\Bundle\Forms\Admin\GiftProducts\ValueCardForm;
use Marktic\Promotion\Bundle\Forms\Admin\GiftProducts\CouponCardForm;
use Marktic\Promotion\GiftProducts\Models\GiftProduct;
use Marktic\Promotion\GiftProducts\Models\Types\CouponCard;
use Marktic\Promotion\Utility\PromotionServices;
use ByTIC\MediaLibraryModule\MediaModule;

/**
 * @method GiftProduct getModelFromRequest()
 */
trait MktPromotionsGiftProductsControllerTrait
{
    use AbstractControllerTrait;
    use HasModelLister;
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

        $item = $this->getModelFromRequest();

        $this->payload()->with([
            'uploadURL' => $item->getAsyncUploadGalleryURL()
        ]);

        MediaModule::initAssets();
    }

    public function addNewModel(): \Nip\Records\AbstractModels\Record
    {
        /** @var GiftProduct $item */
        $item = parent::addNewModel();

        $item->setPool($this->getRequest()->get('pool'));
        $item->setPoolId((int)$this->getRequest()->get('pool_id'));
        $item->setTypeObject($this->getRequest()->get('type'));

        return $item;
    }

    protected function getModelFormClass($model, $action = null): string
    {
        $type = $model?->getType() ?: $this->getRequest()->get('type');

        if (CouponCard::NAME === $type) {
            return CouponCardForm::class;
        }

        return ValueCardForm::class;
    }
}
