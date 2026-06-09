<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\UserAgenciesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\UserAgenciesTable Test Case
 */
class UserAgenciesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\UserAgenciesTable
     */
    protected $UserAgencies;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.UserAgencies',
        'app.Users',
        'app.Agencies',
        'app.Companies',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('UserAgencies') ? [] : ['className' => UserAgenciesTable::class];
        $this->UserAgencies = $this->getTableLocator()->get('UserAgencies', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->UserAgencies);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\UserAgenciesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\UserAgenciesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
