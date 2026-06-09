<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * IngredientInventoriesFixture
 */
class IngredientInventoriesFixture extends TestFixture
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
                'inventory_date' => '2026-06-01 15:57:09',
                'type' => 'Lorem ipsum dolor ',
                'status' => 'Lorem ipsum dolor ',
                'notes' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'created' => 1780325829,
                'modified' => 1780325829,
                'created_by' => 1,
                'modified_by' => 1,
            ],
        ];
        parent::init();
    }
}
