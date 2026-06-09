<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SupplyDeliveryItemsFixture
 */
class SupplyDeliveryItemsFixture extends TestFixture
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
                'supply_delivery_id' => 1,
                'ingredient_id' => 1,
                'quantity_received' => 1.5,
            ],
        ];
        parent::init();
    }
}
