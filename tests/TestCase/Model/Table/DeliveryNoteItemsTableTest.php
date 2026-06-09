<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DeliveryNoteItemsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DeliveryNoteItemsTable Test Case
 */
class DeliveryNoteItemsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DeliveryNoteItemsTable
     */
    protected $DeliveryNoteItems;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.DeliveryNoteItems',
        'app.DeliveryNotes',
        'app.Orders',
        'app.OrderItems',
        'app.Customers',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DeliveryNoteItems') ? [] : ['className' => DeliveryNoteItemsTable::class];
        $this->DeliveryNoteItems = $this->getTableLocator()->get('DeliveryNoteItems', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DeliveryNoteItems);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DeliveryNoteItemsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\DeliveryNoteItemsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
