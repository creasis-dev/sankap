<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductionShiftsFixture
 */
class ProductionShiftsFixture extends TestFixture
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
                'name' => 'Lorem ipsum dolor sit amet',
                'start_hour' => '06:27:59',
                'end_hour' => '06:27:59',
                'company_id' => 1,
                'agency_id' => 1,
            ],
        ];
        parent::init();
    }
}
