<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SupplyDeliveriesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SupplyDeliveriesTable Test Case
 */
class SupplyDeliveriesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\SupplyDeliveriesTable
     */
    protected $SupplyDeliveries;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.SupplyDeliveries',
        'app.SupplyOrders',
        'app.SupplyDeliveryItems',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('SupplyDeliveries') ? [] : ['className' => SupplyDeliveriesTable::class];
        $this->SupplyDeliveries = $this->getTableLocator()->get('SupplyDeliveries', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->SupplyDeliveries);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\SupplyDeliveriesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\SupplyDeliveriesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
