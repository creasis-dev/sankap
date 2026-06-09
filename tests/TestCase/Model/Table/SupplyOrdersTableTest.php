<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SupplyOrdersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SupplyOrdersTable Test Case
 */
class SupplyOrdersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\SupplyOrdersTable
     */
    protected $SupplyOrders;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.SupplyOrders',
        'app.Companies',
        'app.Agencies',
        'app.Suppliers',
        'app.Expenses',
        'app.SupplyOrderItems',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('SupplyOrders') ? [] : ['className' => SupplyOrdersTable::class];
        $this->SupplyOrders = $this->getTableLocator()->get('SupplyOrders', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->SupplyOrders);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\SupplyOrdersTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\SupplyOrdersTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
