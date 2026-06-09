<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AgenciesCustomersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AgenciesCustomersTable Test Case
 */
class AgenciesCustomersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AgenciesCustomersTable
     */
    protected $AgenciesCustomers;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.AgenciesCustomers',
        'app.Companies',
        'app.Agencies',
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
        $config = $this->getTableLocator()->exists('AgenciesCustomers') ? [] : ['className' => AgenciesCustomersTable::class];
        $this->AgenciesCustomers = $this->getTableLocator()->get('AgenciesCustomers', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->AgenciesCustomers);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\AgenciesCustomersTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\AgenciesCustomersTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
