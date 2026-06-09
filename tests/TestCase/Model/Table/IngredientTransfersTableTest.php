<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\IngredientTransfersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\IngredientTransfersTable Test Case
 */
class IngredientTransfersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\IngredientTransfersTable
     */
    protected $IngredientTransfers;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.IngredientTransfers',
        'app.Companies',
        'app.SourceAgencies',
        'app.DestinationAgencies',
        'app.Ingredients',
        'app.IngredientTransferLogs',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('IngredientTransfers') ? [] : ['className' => IngredientTransfersTable::class];
        $this->IngredientTransfers = $this->getTableLocator()->get('IngredientTransfers', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->IngredientTransfers);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\IngredientTransfersTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\IngredientTransfersTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
