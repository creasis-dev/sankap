<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TillsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TillsTable Test Case
 */
class TillsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\TillsTable
     */
    protected $Tills;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Tills',
        'app.Companies',
        'app.Agencies',
        'app.Credits',
        'app.Expenses',
        'app.Payments',
        'app.Sessions',
        'app.Users',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Tills') ? [] : ['className' => TillsTable::class];
        $this->Tills = $this->getTableLocator()->get('Tills', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Tills);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\TillsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\TillsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
