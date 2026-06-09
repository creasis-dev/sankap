<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\IngredientInventoryItemsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\IngredientInventoryItemsTable Test Case
 */
class IngredientInventoryItemsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\IngredientInventoryItemsTable
     */
    protected $IngredientInventoryItems;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.IngredientInventoryItems',
        'app.IngredientInventories',
        'app.Agencies',
        'app.Ingredients',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('IngredientInventoryItems') ? [] : ['className' => IngredientInventoryItemsTable::class];
        $this->IngredientInventoryItems = $this->getTableLocator()->get('IngredientInventoryItems', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->IngredientInventoryItems);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\IngredientInventoryItemsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\IngredientInventoryItemsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
