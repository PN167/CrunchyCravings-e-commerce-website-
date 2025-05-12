<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\StoreLocationsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\StoreLocationsTable Test Case
 */
class StoreLocationsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\StoreLocationsTable
     */
    protected $StoreLocations;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.StoreLocations',
        'app.Orders',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('StoreLocations') ? [] : ['className' => StoreLocationsTable::class];
        $this->StoreLocations = $this->getTableLocator()->get('StoreLocations', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->StoreLocations);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\StoreLocationsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
