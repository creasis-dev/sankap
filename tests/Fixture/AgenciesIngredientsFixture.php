<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AgenciesIngredientsFixture
 */
class AgenciesIngredientsFixture extends TestFixture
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
                'agency_id' => 1,
                'ingredient_id' => 1,
                'quantity' => 1.5,
            ],
        ];
        parent::init();
    }
}
