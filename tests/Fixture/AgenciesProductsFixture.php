<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AgenciesProductsFixture
 */
class AgenciesProductsFixture extends TestFixture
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
                'product_id' => 1,
                'price' => 1.5,
                'mass_grams' => 1.5,
                'status' => 'Lorem ip',
                'discount_value' => 1.5,
                'to_be_produced' => 1,
                'created' => 1777045037,
                'modified' => 1777045037,
                'deleted_at' => 1777045037,
            ],
        ];
        parent::init();
    }
}
