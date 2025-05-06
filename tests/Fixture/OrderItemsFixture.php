<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * OrderItemsFixture
 */
class OrderItemsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'order_id' => 1,
                'product_id' => 1,
                'product_name' => 'Lorem ipsum dolor sit amet',
                'price' => 1.5,
                'quantity' => 1,
                'subtotal' => 1.5,
            ],
        ];
        parent::init();
    }
}
