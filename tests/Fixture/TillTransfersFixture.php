<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TillTransfersFixture
 */
class TillTransfersFixture extends TestFixture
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
                'uuid' => '37aaf12c-5b8f-4359-b304-5d1bcde67ff7',
                'company_id' => 1,
                'agency_id' => 1,
                'source_till_id' => 1,
                'destination_till_id' => 1,
                'amount' => 1.5,
                'reference' => 'Lorem ipsum dolor sit amet',
                'note' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'status' => 'Lorem ipsum dolor ',
                'created_by' => 1,
                'validated_by' => 1,
                'validated_at' => '2026-05-25 05:03:22',
                'created' => '2026-05-25 05:03:22',
                'modified' => '2026-05-25 05:03:22',
            ],
        ];
        parent::init();
    }
}
