<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SupplyDeliveryItemsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SupplyDeliveryItemsTable Test Case
 */
class SupplyDeliveryItemsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\SupplyDeliveryItemsTable
     */
    protected $SupplyDeliveryItems;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.SupplyDeliveryItems',
        'app.SupplyDeliveries',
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
        $config = $this->getTableLocator()->exists('SupplyDeliveryItems') ? [] : ['className' => SupplyDeliveryItemsTable::class];
        $this->SupplyDeliveryItems = $this->getTableLocator()->get('SupplyDeliveryItems', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->SupplyDeliveryItems);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\SupplyDeliveryItemsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\SupplyDeliveryItemsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
