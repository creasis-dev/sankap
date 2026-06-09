<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AgencyFinancesFixture
 */
class AgencyFinancesFixture extends TestFixture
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
                'entry_date' => '2026-04-24',
                'start_date' => '2026-04-24',
                'end_date' => '2026-04-24',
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
            ],
        ];
        parent::init();
    }
}
