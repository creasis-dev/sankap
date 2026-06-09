<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductionsIngredientsFixture
 */
class ProductionsIngredientsFixture extends TestFixture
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
                'production_id' => 1,
                'ingredient_id' => 1,
                'used_quantity' => 1.5,
            ],
        ];
        parent::init();
    }
}
