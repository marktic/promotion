<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Frontend;

use Marktic\Promotion\GiftCards\Models\GiftCard;
use Marktic\Promotion\Bundle\Controllers\Behaviours\FindsGiftCardByUuid;
use Marktic\Promotion\Bundle\Controllers\Behaviours\ChecksPoolAccess;
use ByTIC\Controllers\Behaviors\Models\HasModelLister;

/**
 * @method GiftCard getModelFromRequest()
 */
trait MktPromotionsGiftCardsControllerTrait
{
    use AbstractControllerTrait;
    use ChecksPoolAccess;
    use FindsGiftCardByUuid;
    use HasModelLister;

    /**
     * The payment is started by the application that uses the package.
     */
    public function paymentRedirect()
    {
    }

    public function thankYou()
    {
        $giftCard = $this->getModelFromRequest();

        $this->payload()->with([
            'giftCard' => $giftCard,
        ]);
    }
}
