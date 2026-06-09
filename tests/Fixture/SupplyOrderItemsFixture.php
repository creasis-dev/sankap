<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SupplyOrderItemsFixture
 */
class SupplyOrderItemsFixture extends TestFixture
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
                'supply_order_id' => 1,
                'ingredient_id' => 1,
                'quantity_ordered' => 1.5,
                'quantity_received' => 1.5,
                'unit_price' => 1.5,
                'subtotal' => 1.5,
            ],
        ];
        parent::init();
    }
}
