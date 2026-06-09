<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AgenciesCustomersFixture
 */
class AgenciesCustomersFixture extends TestFixture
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
                'uuid' => 'ef7183d4-9c66-4ea6-849b-92ec6806745d',
                'company_id' => 1,
                'agency_id' => 1,
                'customer_id' => 1,
                'status' => 1,
                'discount_value' => 1.5,
                'amount_due' => 1.5,
                'created' => '2026-04-28 08:56:00',
                'modified' => '2026-04-28 08:56:00',
                'deleted_at' => '2026-04-28 08:56:00',
            ],
        ];
        parent::init();
    }
}
