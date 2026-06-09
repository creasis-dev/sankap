<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductionSessionsIngredientsFixture
 */
class ProductionSessionsIngredientsFixture extends TestFixture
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
                'production_session_id' => 1,
                'ingredient_id' => 1,
                'initial_stock_quantity' => 1.5,
                'end_stock_quantity' => 1.5,
                'used_quantity' => 1.5,
            ],
        ];
        parent::init();
    }
}
