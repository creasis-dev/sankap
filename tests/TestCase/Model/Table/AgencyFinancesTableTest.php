<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AgencyFinancesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AgencyFinancesTable Test Case
 */
class AgencyFinancesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AgencyFinancesTable
     */
    protected $AgencyFinances;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.AgencyFinances',
        'app.Companies',
        'app.Agencies',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('AgencyFinances') ? [] : ['className' => AgencyFinancesTable::class];
        $this->AgencyFinances = $this->getTableLocator()->get('AgencyFinances', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->AgencyFinances);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\AgencyFinancesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\AgencyFinancesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
