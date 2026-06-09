<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ExpenseProofsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ExpenseProofsTable Test Case
 */
class ExpenseProofsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ExpenseProofsTable
     */
    protected $ExpenseProofs;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.ExpenseProofs',
        'app.Expenses',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ExpenseProofs') ? [] : ['className' => ExpenseProofsTable::class];
        $this->ExpenseProofs = $this->getTableLocator()->get('ExpenseProofs', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ExpenseProofs);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\ExpenseProofsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\ExpenseProofsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
