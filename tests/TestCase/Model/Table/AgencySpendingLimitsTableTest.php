<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AgencySpendingLimitsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AgencySpendingLimitsTable Test Case
 */
class AgencySpendingLimitsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AgencySpendingLimitsTable
     */
    protected $AgencySpendingLimits;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.AgencySpendingLimits',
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
        $config = $this->getTableLocator()->exists('AgencySpendingLimits') ? [] : ['className' => AgencySpendingLimitsTable::class];
        $this->AgencySpendingLimits = $this->getTableLocator()->get('AgencySpendingLimits', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->AgencySpendingLimits);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\AgencySpendingLimitsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\AgencySpendingLimitsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
