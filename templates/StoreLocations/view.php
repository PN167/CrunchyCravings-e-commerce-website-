<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\StoreLocation $storeLocation
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Store Location'), ['action' => 'edit', $storeLocation->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Store Location'), ['action' => 'delete', $storeLocation->id], ['confirm' => __('Are you sure you want to delete # {0}?', $storeLocation->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Store Locations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Store Location'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="storeLocations view content">
            <h3><?= h($storeLocation->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($storeLocation->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Address') ?></th>
                    <td><?= h($storeLocation->address) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phone') ?></th>
                    <td><?= h($storeLocation->phone) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($storeLocation->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($storeLocation->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($storeLocation->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Active') ?></th>
                    <td><?= $storeLocation->active ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Business Hours') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($storeLocation->business_hours)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Orders') ?></h4>
                <?php if (!empty($storeLocation->orders)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Customer Name') ?></th>
                            <th><?= __('Customer Email') ?></th>
                            <th><?= __('Customer Phone') ?></th>
                            <th><?= __('Order Status') ?></th>
                            <th><?= __('Total Amount') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Store Location Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($storeLocation->orders as $order) : ?>
                        <tr>
                            <td><?= h($order->id) ?></td>
                            <td><?= h($order->customer_name) ?></td>
                            <td><?= h($order->customer_email) ?></td>
                            <td><?= h($order->customer_phone) ?></td>
                            <td><?= h($order->order_status) ?></td>
                            <td><?= h($order->total_amount) ?></td>
                            <td><?= h($order->created) ?></td>
                            <td><?= h($order->store_location_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Orders', 'action' => 'view', $order->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Orders', 'action' => 'edit', $order->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Orders', 'action' => 'delete', $order->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $order->id),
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