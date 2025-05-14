<?php
?>
    <div class="d-flex justify-content-center" style="margin-top: 15px">
        <div class="text-center">
            <h2 class="fw-bolder display-3">Welcome back!</h2>
            <p style="font-size: large">
                You have <span style="color: red; font-weight: bold;"><?= h($unreadCount) ?></span>
                unread message<?= $unreadCount !== 1 ? 's' : '' ?>.
            </p>

            <?php if (isset($lowStockCount) && $lowStockCount > 0) : ?>
                <p style="font-size: large">
                    <span style="color: #dc3545; font-weight: bold;"><?= h($lowStockCount) ?></span>
                    product<?= $lowStockCount !== 1 ? 's' : '' ?>
                    <?= $lowStockCount !== 1 ? 'have' : 'has' ?> low inventory!
                    <?= $this->Html->link(
                        'View inventory',
                        ['controller' => 'Products', 'action' => 'index'],
                        ['class' => 'btn btn-outline-danger ms-2'],
                    ) ?>
                </p>
            <?php endif; ?>

            <?php if (isset($pendingOrdersCount) && $pendingOrdersCount > 0) : ?>
                <p style="font-size: x-large">
                    <span style="color: #f0ad4e; font-weight: bold;"><?= h($pendingOrdersCount) ?></span>
                    order<?= $pendingOrdersCount !== 1 ? 's' : '' ?>
                    <?= $pendingOrdersCount !== 1 ? 'are' : 'is' ?> pending!
                    <?= $this->Html->link(
                        'View all orders',
                        ['controller' => 'Orders', 'action' => 'index'],
                        ['class' => 'btn btn-outline-warning ms-2'],
                    ) ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Pending Orders Section -->
<?php if (isset($pendingOrders) && count($pendingOrders) > 0) : ?>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="mb-0">Recent Pending Orders</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($pendingOrders as $order) : ?>
                                    <tr>
                                        <td><?= h($order->order_reference) ?></td>
                                        <td><?= h($order->customer_name) ?></td>
                                        <td><?= h($order->created->format('M d, Y H:i')) ?></td>
                                        <td>$<?= $this->Number->format($order->total_amount) ?></td>
                                        <td>
                                            <?= $this->Html->link(
                                                'View',
                                                ['controller' => 'Orders', 'action' => 'view', $order->id],
                                                ['class' => 'btn btn-sm btn-primary'],
                                            ) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <?= $this->Html->link(
                            'View All Pending Orders',
                            ['controller' => 'Orders', 'action' => 'index', '?' => ['order_status' => 'pending']],
                            ['class' => 'btn btn-warning'],
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
