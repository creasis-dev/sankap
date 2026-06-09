<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * OrderItemsFixture
 */
class OrderItemsFixture extends TestFixture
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
                'uuid' => 'f97013f3-6d04-4819-bc24-a3ea05561650',
                'order_id' => 1,
                'agency_product_id' => 1,
                'product_id' => 1,
                'quantity' => 1.5,
                'unit_price' => 1.5,
                'subtotal' => 1.5,
                'discount_value' => 1.5,
                'created' => '2026-04-28 08:55:41',
                'deleted_at' => '2026-04-28 08:55:41',
            ],
        ];
        parent::init();
    }
}
