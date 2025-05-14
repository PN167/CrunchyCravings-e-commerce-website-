<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
// Make sure no whitespace or PHP tags before the docblock
?>
<?php $this->setlayout('default');?>
<div class="container py-5 fs-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><?= __('Order Confirmation') ?></h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= __('Thank you! Your order has been successfully placed.') ?>
                    </div>

                    <h5 class="mt-4"><?= __('Order Details') ?></h5>
                    <p><strong><?= __('Order Reference:') ?></strong> <?= h($order->order_reference) ?></p>
                    <p><strong><?= __('Customer Name:') ?></strong> <?= h($order->customer_name) ?></p>
                    <p><strong><?= __('Customer Email:') ?></strong> <?= h($order->customer_email) ?></p>
                    <p><strong><?= __('Customer Phone:') ?></strong> <?= h($order->customer_phone) ?></p>
                    <p><strong><?= __('Order Status:') ?></strong> <span class="badge bg-success"><?= h($order->order_status) ?></span></p>
                    <p><strong><?= __('Payment Status:') ?></strong> <span class="badge bg-success"><?= h($order->payment_status) ?></span></p>

                    <?php if (isset($order->store_location) && $order->store_location): ?>
                        <p><strong><?= __('Pickup Location:') ?></strong> <?= h($order->store_location->name) ?></p>
                        <p><strong><?= __('Address:') ?></strong> <?= h($order->store_location->address) ?></p>
                        <p><strong><?= __('Business Hours:') ?></strong> <?= h($order->store_location->business_hours) ?></p>
                    <?php endif; ?>

                    <h5 class="mt-4"><?= __('Items Ordered') ?></h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($order->order_items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (isset($item->product) && $item->product): ?>
                                                <div class="me-2" style="width: 40px; height: 40px;">
                                                    <?php
                                                    $imageUrl = $item->product->image_url ?
                                                        $this->Url->build('/') . $item->product->image_url :
                                                        $this->Url->build('/img/no-image.jpg');
                                                    ?>
                                                    <img src="<?= $imageUrl ?>" alt="<?= h($item->product_name) ?>" class="img-fluid rounded">
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= h($item->product_name) ?></strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$<?= number_format($item->price, 2) ?></td>
                                    <td><?= $item->quantity ?></td>
                                    <td class="text-end">$<?= number_format($item->subtotal, 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th class="text-end">$<?= number_format($order->total_amount, 2) ?></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-4 text-center">
                        <?= $this->Html->link(
                            '<i class="fas fa-shopping-cart me-2"></i>' . __('Continue Shopping'),
                            ['controller' => 'Products', 'action' => 'displayProducts'],
                            ['class' => 'btn btn-primary', 'escape' => false]
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
