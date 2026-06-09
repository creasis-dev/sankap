<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AgenciesFixture
 */
class AgenciesFixture extends TestFixture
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
                'manager_id' => 1,
                'manager_name' => 'Lorem ipsum dolor sit amet',
                'manager_phone' => 'Lorem ipsum dolor sit amet',
                'manager_email' => 'Lorem ipsum dolor sit amet',
                'name' => 'Lorem ipsum dolor sit amet',
                'code' => 'Lorem ipsum dolor sit amet',
                'description' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'city' => 'Lorem ipsum dolor sit amet',
                'region' => 'Lorem ipsum dolor sit amet',
                'address' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'phone' => 'Lorem ipsum dolor sit amet',
                'email' => 'Lorem ipsum dolor sit amet',
                'currency' => '',
                'currency_long' => '',
                'last_finance_snapshot_date' => '2026-04-23 16:42:20',
                'gain' => 1.5,
                'expense' => 1.5,
                'losses' => 1.5,
                'cash_on_hand' => 1.5,
                'bank_balance' => 1.5,
                'balance' => 1.5,
                'working_capital' => 1.5,
                'working_capital_req' => 1.5,
                'net_cash' => 1.5,
                'total_receivables' => 1.5,
                'total_payables' => 1.5,
                'debt' => 1.5,
                'status' => 'Lorem ipsum dolor ',
                'created' => 1776962540,
                'modified' => 1776962540,
                'deleted_at' => 1776962540,
                'created_by' => 1,
                'modified_by' => 1,
                'deleted_by' => 1,
            ],
        ];
        parent::init();
    }
}
