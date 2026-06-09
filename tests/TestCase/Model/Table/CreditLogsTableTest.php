<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CreditLogsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CreditLogsTable Test Case
 */
class CreditLogsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CreditLogsTable
     */
    protected $CreditLogs;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.CreditLogs',
        'app.Companies',
        'app.Agencies',
        'app.Customers',
        'app.Payments',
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
        $config = $this->getTableLocator()->exists('CreditLogs') ? [] : ['className' => CreditLogsTable::class];
        $this->CreditLogs = $this->getTableLocator()->get('CreditLogs', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->CreditLogs);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\CreditLogsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\CreditLogsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
