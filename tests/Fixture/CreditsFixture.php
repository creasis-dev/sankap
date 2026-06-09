<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CreditsFixture
 */
class CreditsFixture extends TestFixture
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
                'uuid' => '88c6c2ca-6ec4-4e51-9dbe-1675233b965d',
                'company_id' => 1,
                'agency_id' => 1,
                'customer_id' => 1,
                'session_id' => 1,
                'payment_id' => 1,
                'user_id' => 1,
                'type' => 1,
                'amount' => 1.5,
                'balance_before' => 1.5,
                'balance_after' => 1.5,
                'note' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'created' => '2026-05-22 03:00:58',
                'modified' => '2026-05-22 03:00:58',
                'deleted_at' => '2026-05-22 03:00:58',
                'created_by' => 1,
                'modified_by' => 1,
                'deleted_by' => 1,
            ],
        ];
        parent::init();
    }
}
