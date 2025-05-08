<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * OrdersFixture
 */
class OrdersFixture extends TestFixture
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
                'customer_name' => 'Lorem ipsum dolor sit amet',
                'customer_email' => 'Lorem ipsum dolor sit amet',
                'customer_phone' => 'Lorem ipsum dolor sit amet',
                'order_status' => 'Lorem ipsum dolor sit amet',
                'total_amount' => 1.5,
                'created' => '2025-05-06 11:09:59',
            ],
        ];
        parent::init();
    }
}
