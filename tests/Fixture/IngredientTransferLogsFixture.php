<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * IngredientTransferLogsFixture
 */
class IngredientTransferLogsFixture extends TestFixture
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
                'ingredient_transfer_id' => 1,
                'status' => 'Lorem ipsum dolor sit amet',
                'created_by' => 1,
                'created' => 1780325701,
            ],
        ];
        parent::init();
    }
}
