<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SupplyOrderItemsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SupplyOrderItemsTable Test Case
 */
class SupplyOrderItemsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\SupplyOrderItemsTable
     */
    protected $SupplyOrderItems;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.SupplyOrderItems',
        'app.SupplyOrders',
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
        $config = $this->getTableLocator()->exists('SupplyOrderItems') ? [] : ['className' => SupplyOrderItemsTable::class];
        $this->SupplyOrderItems = $this->getTableLocator()->get('SupplyOrderItems', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->SupplyOrderItems);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\SupplyOrderItemsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\SupplyOrderItemsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
