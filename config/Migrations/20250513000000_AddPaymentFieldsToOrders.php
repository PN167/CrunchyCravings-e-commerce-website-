<?php
use Migrations\AbstractMigration;

class AddPaymentFieldsToOrders extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('orders');

        $table->addColumn('payment_status', 'string', [
            'default' => 'pending',
            'limit' => 50,
            'null' => false,
        ]);

        $table->addColumn('payment_id', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => true,
        ]);

        $table->addColumn('order_reference', 'string', [
            'default' => null,
            'limit' => 100,
            'null' => true,
        ]);

        $table->update();
    }
}
