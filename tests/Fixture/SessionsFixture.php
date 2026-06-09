<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SessionsFixture
 */
class SessionsFixture extends TestFixture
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
                'uuid' => '9047163b-94d6-4b51-8b48-3431dd8aab81',
                'user_id' => 1,
                'agency_id' => 1,
                'company_id' => 1,
                'opening_date' => '2026-04-28 08:55:21',
                'open_by' => 1,
                'closing_date' => '2026-04-28 08:55:21',
                'close_by' => 1,
                'opening_balance' => 1.5,
                'expected_balance' => 1.5,
                'closing_balance' => 1.5,
                'status' => 1,
                'created' => '2026-04-28 08:55:21',
                'modified' => '2026-04-28 08:55:21',
                'deleted_at' => '2026-04-28 08:55:21',
            ],
        ];
        parent::init();
    }
}
