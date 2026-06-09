<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CreditsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CreditsTable Test Case
 */
class CreditsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CreditsTable
     */
    protected $Credits;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Credits',
        'app.Companies',
        'app.Agencies',
        'app.Customers',
        'app.Sessions',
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
        $config = $this->getTableLocator()->exists('Credits') ? [] : ['className' => CreditsTable::class];
        $this->Credits = $this->getTableLocator()->get('Credits', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Credits);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\CreditsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\CreditsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
