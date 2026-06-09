<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductionsProductsFixture
 */
class ProductionsProductsFixture extends TestFixture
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
                'product_id' => 1,
                'quantity' => 1,
                'unit_price' => 1.5,
                'unit_weight' => 1.5,
                'total_price' => 1.5,
                'total_weight' => 1.5,
            ],
        ];
        parent::init();
    }
}
