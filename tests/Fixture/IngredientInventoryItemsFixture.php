<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * IngredientInventoryItemsFixture
 */
class IngredientInventoryItemsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'ingredient_inventory_id' => 1,
                'agency_id' => 1,
                'ingredient_id' => 1,
                'theoretical_quantity' => 1.5,
                'actual_quantity' => 1.5,
                'discrepancy' => 1.5,
            ],
        ];
        parent::init();
    }
}
