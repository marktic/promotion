<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Repairs the tables made by the earlier migrations. It only changes what is wrong, so it is safe on any database.
 */
final class MktPromotionRepairColumns extends AbstractMigration
{
    public function up(): void
    {
        $this->makeGiftCardLinksOptional();
        $this->addSessionSubject();
    }

    /**
     * Nothing to revert: gift cards without a promotion do not fit in the old columns.
     */
    public function down(): void
    {
    }

    /**
     * A gift card gets its promotion and its code only after it is issued.
     */
    private function makeGiftCardLinksOptional(): void
    {
        if (!$this->hasTable('mkt_gift_cards')) {
            return;
        }

        $table = $this->table('mkt_gift_cards');
        foreach ($table->getColumns() as $column) {
            if (in_array($column->getName(), ['promotion_id', 'code_id'], true) && !$column->isNull()) {
                $column->setNull(true);
                $table->changeColumn($column->getName(), $column)->update();
            }
        }
    }

    /**
     * The sessions table could be created with the columns `pool_id` and `pool`, but the code uses the subject.
     */
    private function addSessionSubject(): void
    {
        if (!$this->hasTable('mkt_promotions_sessions')) {
            return;
        }

        $table = $this->table('mkt_promotions_sessions');
        foreach (['pool_id' => 'subject_id', 'pool' => 'subject'] as $old => $new) {
            if ($table->hasColumn($new)) {
                continue;
            }

            if ($table->hasColumn($old)) {
                $table->renameColumn($old, $new)->update();
            } else {
                $table->addColumn($new, 'subject' === $new ? 'string' : 'integer', ['null' => true])->update();
            }
            $table->addIndex([$new])->update();
        }
    }
}
