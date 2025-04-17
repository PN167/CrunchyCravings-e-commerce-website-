<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ProductLabelAssociationsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ProductLabelAssociationsTable Test Case
 */
class ProductLabelAssociationsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ProductLabelAssociationsTable
     */
    protected $ProductLabelAssociations;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.ProductLabelAssociations',
        'app.Products',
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
        $config = $this->getTableLocator()->exists('ProductLabelAssociations') ? [] : ['className' => ProductLabelAssociationsTable::class];
        $this->ProductLabelAssociations = $this->getTableLocator()->get('ProductLabelAssociations', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ProductLabelAssociations);

        parent::tearDown();
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\ProductLabelAssociationsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
