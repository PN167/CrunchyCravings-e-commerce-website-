<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Order> $orders
 * @var array $storeLocations
 */
?>
<head>
    <style>
        .status-pending {
            color: #f0ad4e;
            font-weight: bold;
        }

        .status-confirmed {
            color: #5cb85c;
            font-weight: bold;
        }

        .status-cancelled {
            color: #d9534f;
            font-weight: bold;
        }
        .status-completed {
            color: #5bc0de;
            font-weight: bold;
        }
    </style>
</head>
<div class="orders index content">
    <h3><?= __('Orders') ?></h3>

    <!-- Search and Filter Section -->
    <div class="search-filter-container">
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'search-filter-form']) ?>
        <div class="search-box">
            <?= $this->Form->control('search', [
                'label' => 'Search Orders',
                'placeholder' => 'Search by customer name or email...',
                'value' => $this->request->getQuery('search'),
                'class' => 'form-control fs-4'
            ]) ?>
        </div>
        <div class="filter-options">
            <span class="filter-label"><?= __('Filter by:') ?></span>

            <?= $this->Form->select('order_status', [
                '' => 'All Statuses',
                'pending' => 'Pending',
                'confirmed' => 'Confirmed',
                'cancelled' => 'Cancelled'
            ], [
                'value' => $this->request->getQuery('order_status'),
                'class' => 'form-control fs-4'
            ]) ?>

            <?php
            // Ensure store location IDs are explicitly converted to strings for proper comparison
            $storeLocationOptions = ['' => 'All Locations'];
            foreach ($storeLocations as $id => $name) {
                // Force ID to be a string to ensure proper matching in dropdown
                $storeLocationOptions[(string)$id] = $name;
            }
            ?>

            <?= $this->Form->select('store_location_id',
                $storeLocationOptions,
                [
                    'value' => (string)$this->request->getQuery('store_location_id'), // Force to string
                    'class' => 'form-control fs-4',
                    'id' => 'store-location-filter'
                ]
            ) ?>

            <?= $this->Form->button(__('Apply Filter'), ['class' => 'button fs-4']) ?>
            <?= $this->Html->link(__('Reset'), ['action' => 'index'], ['class' => 'button button-clear fs-4']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
            <tr>
                <th><?= $this->Paginator->sort('order_reference') ?></th>
                <th><?= $this->Paginator->sort('customer_name') ?></th>
                <th><?= $this->Paginator->sort('customer_email') ?></th>
                <th><?= $this->Paginator->sort('customer_phone') ?></th>
                <th><?= $this->Paginator->sort('store_location') ?></th>
                <th><?= $this->Paginator->sort('total_amount') ?></th>
                <th><?= $this->Paginator->sort('order_status') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= h($order->order_reference) ?></td>
                    <td><?= h($order->customer_name) ?></td>
                    <td><?= h($order->customer_email) ?></td>
                    <td><?= h($order->customer_phone) ?></td>
                    <td><?= h($order->store_location->name) ?></td>
                    <td>$<?= $order->total_amount === null ? '' : $this->Number->format($order->total_amount) ?></td>
                    <td>
                        <?php
                        $statusClass = 'status-' . $order->order_status;
                        echo '<span class="' . $statusClass . '">' . h($order->order_status) . '</span>';
                        ?>
                    </td>
                    <td class="actions">
                        <div class="hr-between-buttons">
                            <?= $this->Html->link(__('View'), ['action' => 'view', $order->id], [
                                'class' => 'button button-clear view-details fs-4'
                            ]) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $order->id],
                                [
                                    'class' => 'button button-clear delete fs-4',
                                    'method' => 'delete',
                                    'confirm' => __('Are you sure you want to delete {0}\'s order?', $order->customer_name),
                                ]
                            ) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>

<style>
    /* Additional styling for filter options */
    .filter-options {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .filter-options select {
        min-width: 150px;
    }
</style>
