<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AgencySpendingLimitsFixture
 */
class AgencySpendingLimitsFixture extends TestFixture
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
                'company_id' => 1,
                'agency_id' => 1,
                'limit_amount' => 1.5,
                'effective_from' => '2026-05-16',
                'effective_to' => '2026-05-16',
                'created_by' => 1,
                'created' => 1778896038,
                'updated_by' => 1,
                'modified' => 1778896038,
                'modified_count' => 1,
                'times_reached_count' => 1,
            ],
        ];
        parent::init();
    }
}
