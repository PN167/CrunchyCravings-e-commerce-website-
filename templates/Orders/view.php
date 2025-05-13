<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
?>
    <div class="column column-80">
        <div class="orders view content">
            <h3>Order #<?= h($order->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Customer Name') ?></th>
                    <td><?= h($order->customer_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer Email') ?></th>
                    <td><?= h($order->customer_email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer Phone') ?></th>
                    <td><?= h($order->customer_phone) ?></td>
                </tr>
                <tr>
                    <th><?= __('Store Location') ?></th>
                    <td><?= $order->store_location ? h($order->store_location->name) : 'N/A' ?></td>
                </tr>
                <tr>
                    <th><?= __('Order Status') ?></th>
                    <td>
                        <?= $this->Form->create($order, ['url' => ['action' => 'edit', $order->id]]) ?>
                        <div class="input-group">
                            <?= $this->Form->select('order_status',
                                [
                                    'pending' => 'Pending',
                                    'confirmed' => 'Confirmed',
                                    'completed' => 'Completed',
                                    'cancelled' => 'Cancelled'
                                ],
                                ['value' => $order->order_status])
                            ?>
                            <?= $this->Form->button(__('Update Status'), ['class' => 'button-small']) ?>
                        </div>
                        <?= $this->Form->end() ?>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Total Amount') ?></th>
                    <td>$<?= $order->total_amount === null ? '' : $this->Number->format($order->total_amount) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($order->created) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Ordered Items') ?></h4>
                <?php if (!empty($order->order_items)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Product Id') ?></th>
                            <th><?= __('Product Name') ?></th>
                            <th><?= __('Price') ?></th>
                            <th><?= __('Quantity') ?></th>
                            <th><?= __('Subtotal') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($order->order_items as $orderItem) : ?>
                        <tr>
                            <td><?= h($orderItem->product_id) ?></td>
                            <td><?= h($orderItem->product_name) ?></td>
                            <td>$<?= h($orderItem->price) ?></td>
                            <td><?= h($orderItem->quantity) ?></td>
                            <td>$<?= h($orderItem->subtotal) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'OrderItems', 'action' => 'view', $orderItem->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'OrderItems', 'action' => 'edit', $orderItem->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'OrderItems', 'action' => 'delete', $orderItem->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $orderItem->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
