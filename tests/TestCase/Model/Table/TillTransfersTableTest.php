<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TillTransfersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TillTransfersTable Test Case
 */
class TillTransfersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\TillTransfersTable
     */
    protected $TillTransfers;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.TillTransfers',
        'app.Companies',
        'app.Agencies',
        'app.SourceTills',
        'app.DestinationTills',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('TillTransfers') ? [] : ['className' => TillTransfersTable::class];
        $this->TillTransfers = $this->getTableLocator()->get('TillTransfers', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->TillTransfers);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\TillTransfersTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\TillTransfersTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
