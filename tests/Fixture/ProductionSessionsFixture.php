<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductionSessionsFixture
 */
class ProductionSessionsFixture extends TestFixture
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
                'user_id' => 1,
                'open_by' => 1,
                'close_by' => 1,
                'start_time' => 1777003047,
                'end_time' => 1777003047,
                'dough_value' => 1.5,
                'avg_unit_weight' => 1.5,
                'avg_unit_price' => 1.5,
                'avg_weight_per_bag' => 1.5,
                'avg_price_per_bag' => 1.5,
                'avg_produced_qty' => 1.5,
                'status' => 'Lorem ip',
            ],
        ];
        parent::init();
    }
}
