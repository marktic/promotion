<?php declare(strict_types=1);

use Marktic\Promotion\Bundle\Models\PromotionActions\PromotionAction;
use Marktic\Promotion\CartPromotions\Models\CartPromotion;
use Nip\Utility\EncodedHtmlString;
use Nip\View\View;

/**
 * @var View              $this
 * @var CartPromotion     $item
 * @var PromotionAction[] $actions
 */
$actions = $item->getPromotionActions();
?>
<tr>
    <td>
        <a href="<?= $item->getURL(); ?>" title="">
            <?= EncodedHtmlString::encode($item->getName(), false); ?>
        </a>
    </td>
    <td><?= $item->getTypeObject()->getLabelHTML(); ?></td>
    <td><?= EncodedHtmlString::encode($item->getCode(), false); ?></td>
    <td>
        <?= $item->getUsed(); ?> /
        <?= $item->getUsageLimit(); ?>
    </td>
    <td>
        <?= $this->load('/mkt_promotion_actions/modules/lists/promotion', ['actions' => $actions]); ?>
    </td>
    <td>
        <?= translator()->trans($item->isExclusive() ? 'yes' : 'no'); ?>
    </td>
    <td>
        <?= $this->load('/mkt_base/modules/validity', ['item' => $item]); ?>
    </td>
</tr>