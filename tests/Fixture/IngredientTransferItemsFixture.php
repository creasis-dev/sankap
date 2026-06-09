<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * IngredientTransferItemsFixture
 */
class IngredientTransferItemsFixture extends TestFixture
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
                'ingredient_id' => 1,
                'quantity' => 1.5,
            ],
        ];
        parent::init();
    }
}
