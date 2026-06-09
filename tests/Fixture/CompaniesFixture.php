<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CompaniesFixture
 */
class CompaniesFixture extends TestFixture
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
                'owner_id' => 1,
                'owner_name' => 'Lorem ipsum dolor sit amet',
                'owner_phone' => 'Lorem ipsum dolor sit amet',
                'owner_email' => 'Lorem ipsum dolor sit amet',
                'name' => 'Lorem ipsum dolor sit amet',
                'trade_name' => 'Lorem ipsum dolor sit amet',
                'rccm' => 'Lorem ipsum dolor sit amet',
                'nui' => 'Lorem ipsum dolor sit amet',
                'sector' => 'Lorem ipsum dolor sit amet',
                'legal_form' => 'Lorem ipsum dolor sit amet',
                'headquarters' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'city' => 'Lorem ipsum dolor sit amet',
                'region' => 'Lorem ipsum dolor sit amet',
                'country' => 'Lorem ipsum dolor sit amet',
                'currency' => '',
                'currency_long' => '',
                'last_finance_snapshot_date' => '2026-04-23 16:29:08',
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
                'phone' => 'Lorem ipsum dolor sit amet',
                'email' => 'Lorem ipsum dolor sit amet',
                'website' => 'Lorem ipsum dolor sit amet',
                'logo_url' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'created' => 1776961748,
                'modified' => 1776961748,
                'created_by' => 1,
                'modified_by' => 1,
                'deleted_at' => 1776961748,
                'deleted_by' => 1,
                'status' => 'Lorem ipsum dolor ',
            ],
        ];
        parent::init();
    }
}
