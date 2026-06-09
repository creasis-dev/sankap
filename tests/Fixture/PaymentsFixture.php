<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PaymentsFixture
 */
class PaymentsFixture extends TestFixture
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
                'uuid' => '29c58b76-3ce6-4fb7-b9f3-200e217cd285',
                'company_id' => 1,
                'agency_id' => 1,
                'user_id' => 1,
                'order_id' => 1,
                'session_id' => 1,
                'payment_method_id' => 1,
                'amount' => 1.5,
                'reference' => 'Lorem ipsum dolor sit amet',
                'payment_date' => '2026-04-28 08:57:01',
                'created' => '2026-04-28 08:57:01',
                'modified' => '2026-04-28 08:57:01',
                'deleted_at' => '2026-04-28 08:57:01',
                'created_by' => 1,
                'modified_by' => 1,
                'deleted_by' => 1,
            ],
        ];
        parent::init();
    }
}
