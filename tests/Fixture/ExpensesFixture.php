<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ExpensesFixture
 */
class ExpensesFixture extends TestFixture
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
                'company_bank_account_id' => 1,
                'category_id' => 1,
                'subcategory_id' => 1,
                'session_id' => 1,
                'type' => 'Lorem ipsum dolor ',
                'amount' => 1.5,
                'payment_mode' => 'Lorem ipsum dolor ',
                'currency' => '',
                'currency_long' => '',
                'description' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'initiated_by' => 1,
                'initiated_at' => 1779170619,
                'ordered_by' => 1,
                'ordered_at' => 1779170619,
                'planned_for' => 1779170619,
                'is_priority' => 1,
                'approval_required' => 1,
                'approval_by' => 1,
                'approval_at' => 1779170619,
                'executed_by' => 1,
                'executed_at' => 1779170619,
                'completed_by' => 1,
                'completed_at' => 1779170619,
                'validated_by' => 1,
                'validated_at' => 1779170619,
                'rejection_reason' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'status' => 'Lorem ipsum dolor sit amet',
                'created' => 1779170619,
                'modified' => 1779170619,
                'deleted_at' => 1779170619,
            ],
        ];
        parent::init();
    }
}
