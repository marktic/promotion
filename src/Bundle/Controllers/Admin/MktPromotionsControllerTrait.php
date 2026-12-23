<?php

declare(strict_types=1);

namespace Marktic\Promotion\Bundle\Controllers\Admin;

use Marktic\Promotion\PromotionCodes\Exceptions\CodeGenerationException;
use Marktic\Promotion\Bundle\Controllers\Behaviours\HasPoolRequest;
use ByTIC\Controllers\Behaviors\Models\HasModelLister;
use Marktic\Promotion\Bundle\Forms\Admin\Promotions\AutomaticForm;
use Marktic\Promotion\Bundle\Forms\Admin\Promotions\CouponCodeForm;
use Marktic\Promotion\CartPromotions\Models\CartPromotion;
use Marktic\Promotion\CartPromotions\Models\CartPromotions;
use Marktic\Promotion\CartPromotions\Models\Types\CouponCode;
use Marktic\Promotion\PromotionCodes\Actions\CreatePromotionCode;
use Marktic\Promotion\PromotionCodes\Actions\GeneratePromotionCodes;
use Marktic\Promotion\Promotions\Actions\Usage\RecalculatePromotionUsage;
use Marktic\Promotion\Utility\PromotionFactories;
use Marktic\Promotion\Utility\PromotionModels;
use Marktic\Promotion\Utility\PromotionServices;

/**
 * @method CartPromotion getModelFromRequest()
 */
trait MktPromotionsControllerTrait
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
            'promotionTypes' => PromotionModels::promotions()->getTypes(),
        ]);
    }

    public function view()
    {
        parent::view();

        $promotion = $this->getModelFromRequest();

        $promotionActions = $promotion->getPromotionActions();
        $promotionCodes = $promotion->getPromotionCodes();
        $promotionRules = $promotion->getPromotionRules();
        $promotionSessions = $promotion->getPromotionSessions();

        $this->payload()->with([
            'promotion_actions' => $promotionActions,
            'promotion_rules' => $promotionRules,
            'promotion_codes' => $promotionCodes,
            'promotion_sessions' => $promotionSessions,
        ]);
    }

    public function recalculateUses()
    {
        $promotion = $this->getModelFromRequest();
        RecalculatePromotionUsage::for($promotion)->handle();
        $this->flashRedirect(
            $this->getModelManager()->getMessage('recalculate'),
            $promotion->compileURL('view'),
        );
    }

    public function createCode(): void
    {
        $promotion = $this->getModelFromRequest();
        CreatePromotionCode::for($promotion)->handle();

        $this->flashRedirect(
            'Promotion code generated.',
            $promotion->compileURL('view'),
            'success'
        );
    }

    public function generateCodes(): void
    {
        $promotion = $this->getModelFromRequest();
        $request = $this->getRequest();
        if (!$request->isMethod('POST')) {
            $this->redirect($promotion->compileURL('view'));

            return;
        }

        try {
            $generatedCodes = GeneratePromotionCodes::for($promotion)
                ->withCount((int) $request->get('codes_count', 1))
                ->withFormat(trim((string) $request->get('codes_format', '{code}')))
                ->withLength((int) $request->get('codes_length', 8))
                ->handle();
        } catch (CodeGenerationException $exception) {
            $this->flashRedirect($exception->getMessage(), $promotion->compileURL('view'), 'error');

            return;
        }

        $this->flashRedirect(
            sprintf('Generated %d promotion codes.', $generatedCodes),
            $promotion->compileURL('view'),
            'success'
        );
    }

    public function addNewModel(): \Nip\Records\AbstractModels\Record
    {
        /** @var CartPromotion $item */
        $item = parent::addNewModel();

        $item->setPool($this->getRequest()->get('pool'));
        $item->setPoolId((int) $this->getRequest()->get('pool_id'));
        $item->setTypeObject($this->getRequest()->get('type'));

        $actionType = $this->getRequest()->get('action_type');
        $promotionAction = PromotionFactories::actions()->create($actionType, []);

        $item->getRelation(CartPromotions::RELATION_ACTIONS)->getResults()->add($promotionAction);

        return $item;
    }

    protected function getModelFormClass($model, $action = null): string
    {
        $type = $model?->getType() ?: $this->getRequest()->get('type');

        if (CouponCode::NAME === $type) {
            return CouponCodeForm::class;
        }

        return AutomaticForm::class;
    }
}
