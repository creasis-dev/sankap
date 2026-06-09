<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * OrdersFixture
 */
class OrdersFixture extends TestFixture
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
                'uuid' => '0e584405-6bc1-4738-99ef-a577f984a4c1',
                'customer_id' => 1,
                'agency_id' => 1,
                'company_id' => 1,
                'production_shift_id' => 1,
                'order_number' => 'Lorem ipsum dolor ',
                'total_discount_value' => 1.5,
                'total_amount' => 1.5,
                'amount_due' => 1.5,
                'status' => 1,
                'delivered_at' => '2026-04-28 08:55:34',
                'delivered_by' => 1,
                'created' => '2026-04-28 08:55:34',
                'modified' => '2026-04-28 08:55:34',
                'deleted_at' => '2026-04-28 08:55:34',
                'created_by' => 1,
                'modified_by' => 1,
                'deleted_by' => 1,
            ],
        ];
        parent::init();
    }
}
