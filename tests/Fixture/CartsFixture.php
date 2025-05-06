<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CartsFixture
 */
class CartsFixture extends TestFixture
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
                'session_id' => 'Lorem ipsum dolor sit amet',
                'created' => '2025-05-06 11:19:50',
            ],
        ];
        parent::init();
    }
}
