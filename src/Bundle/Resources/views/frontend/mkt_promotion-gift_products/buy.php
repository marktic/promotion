<?php

use Nip\Utility\EncodedHtmlString;
use Nip\View\View;

/** @var View $this */
/** @var \Marktic\Promotion\GiftProducts\Models\GiftProduct $giftProduct */
$giftProduct = $this->get('giftProduct');

/** @var \Marktic\Promotion\Bundle\Forms\Frontend\GiftCards\BuyForm $form */
$form = $this->get('form');
?>

<h3>
    <?= EncodedHtmlString::encode($giftProduct->getName(), false); ?>
</h3>

<?= $form->render() ?>
