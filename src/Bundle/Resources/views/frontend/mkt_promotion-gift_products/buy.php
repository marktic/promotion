<?php

use Marktic\Promotion\Utility\Html;
use Nip\View\View;

/** @var View $this */
/** @var \Marktic\Promotion\GiftProducts\Models\GiftProduct $giftProduct */
$giftProduct = $this->get('giftProduct');

/** @var \Marktic\Promotion\Bundle\Forms\Frontend\GiftCards\BuyForm $form */
$form = $this->get('form');
?>

<h3>
    <?= Html::escape($giftProduct->getName()); ?>
</h3>

<?= $form->render() ?>
