<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductionsFixture
 */
class ProductionsFixture extends TestFixture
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
                'user_id' => 1,
                'production_session_id' => 1,
                'recipe_id' => 1,
                'start_time' => 1777143389,
                'end_time' => 1777143389,
                'is_standard' => 1,
                'note' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'status' => 'Lorem ipsum d',
                'dough_value' => 1.5,
                'avg_unit_weight' => 1.5,
                'avg_unit_price' => 1.5,
                'avg_weight_per_bag' => 1.5,
                'avg_price_per_bag' => 1.5,
                'avg_produced_qty' => 1.5,
                'created' => 1777143389,
                'modified' => 1777143389,
                'deleted_at' => 1777143389,
                'created_by' => 1,
                'modified_by' => 1,
                'deleted_by' => 1,
            ],
        ];
        parent::init();
    }
}
