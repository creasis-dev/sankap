<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SupplyOrdersFixture
 */
class SupplyOrdersFixture extends TestFixture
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
                'uuid' => 'Lorem ipsum dolor sit amet',
                'company_id' => 1,
                'agency_id' => 1,
                'supplier_id' => 1,
                'order_number' => 'Lorem ipsum dolor sit amet',
                'invoice_number' => 'Lorem ipsum dolor sit amet',
                'total_amount' => 1.5,
                'discount_value' => 1.5,
                'net_amount' => 1.5,
                'amount_paid' => 1.5,
                'amount_due' => 1.5,
                'delivery_status' => 'Lorem ipsum dolor sit amet',
                'payment_status' => 'Lorem ipsum dolor sit amet',
                'delivery_date' => '2026-06-03 18:10:26',
                'notes' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'created' => 1780506626,
                'modified' => 1780506626,
                'created_by' => 1,
                'modified_by' => 1,
                'deleted_at' => 1780506626,
            ],
        ];
        parent::init();
    }
}
