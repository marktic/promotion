<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\PromotionCodes\Actions;

use Marktic\Promotion\PromotionCodes\Actions\FindAndValidatePromotionCode;
use Marktic\Promotion\PromotionCodes\Exceptions\InvalidPromotionalCode;
use Marktic\Promotion\PromotionCodes\Models\PromotionCode;
use Marktic\Promotion\PromotionCodes\Models\PromotionCodes;
use Marktic\Promotion\Tests\AbstractTest;
use Marktic\Promotion\Tests\Fixtures\Application\Models\PromotionSubjects\PromotionSubject;

class FindInternalPromotionCodeTest extends AbstractTest
{
    public function testTheCodeOfAGiftProductPromotionCannotBeRedeemed(): void
    {
        $this->loadFakeTranslator();

        $code = new PromotionCode();
        $code->setCode('gift-' . md5('1'));

        $repository = \Mockery::mock(PromotionCodes::class)->makePartial();
        $repository->shouldReceive('findOneByCode')->andReturn($code);

        $this->expectException(InvalidPromotionalCode::class);

        (new FindAndValidatePromotionCode($repository))->execute(new PromotionSubject(), $code->getCode());
    }
}
