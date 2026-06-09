<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * RecipesIngredientsFixture
 */
class RecipesIngredientsFixture extends TestFixture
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
                'recipe_id' => 1,
                'ingredient_id' => 1,
                'standard_quantity' => 1.5,
            ],
        ];
        parent::init();
    }
}
