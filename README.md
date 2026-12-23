# Promotion

Promotions, coupon codes and gift cards for applications built on the bytic framework.

## Installation

```bash
composer require marktic/promotion
```

Register `Marktic\Promotion\PromotionServiceProvider` in the application. The defaults for models, tables, currencies and
rule conditions are in [`config/mkt_promotion.php`](config/mkt_promotion.php).

## Concepts

| Name | Meaning |
| --- | --- |
| Pool | The record that owns the promotions, for example an event. |
| Subject | The record that receives the discount, for example an order. It implements `PromotionSubjectInterface`. |
| Action | What the promotion does: fixed discount, percentage discount or fixed price. |
| Rule | A condition that the subject must meet, such as a minimum number of items. |
| Code | A code that applies the promotion. Each code can have its own usage limit and validity. |
| Session | The record that a promotion was applied to a subject. |

## Usage

Redeem a code for a subject:

```php
use Marktic\Promotion\PromotionCodes\Exceptions\InvalidPromotionalCode;
use Marktic\Promotion\PromotionSubjects\Actions\PromotionCodes\RedeemPromotionCode;

try {
    (new RedeemPromotionCode())->for($order, $code);
} catch (InvalidPromotionalCode $exception) {
    $message = $exception->getMessage();
}
```

Generate codes for a promotion:

```php
use Marktic\Promotion\PromotionCodes\Actions\GeneratePromotionCodes;

GeneratePromotionCodes::for($promotion)
    ->withCount(100)
    ->withFormat('SUMMER-{code}')
    ->withLength(8)
    ->handle();
```

Apply the automatic promotions to a subject. The provider returns the promotions that could apply:

```php
use Marktic\Promotion\Promotions\Processor\PromotionProcessor;

(new PromotionProcessor($provider))->process($order);
```

## Development

```bash
composer test      # PHPUnit
composer analyse   # PHPStan
composer cs:check  # code style, cs:fix applies it
```

## Inspiration

* [Sylius Promotion](https://github.com/Sylius/Promotion)
