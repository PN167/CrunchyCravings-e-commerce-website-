<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ProductLabelsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ProductLabelsTable Test Case
 */
class ProductLabelsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ProductLabelsTable
     */
    protected $ProductLabels;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.ProductLabels',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ProductLabels') ? [] : ['className' => ProductLabelsTable::class];
        $this->ProductLabels = $this->getTableLocator()->get('ProductLabels', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ProductLabels);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\ProductLabelsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
