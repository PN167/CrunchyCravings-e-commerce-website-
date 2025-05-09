<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 * @var \Cake\Collection\CollectionInterface $cartItems
 * @var float $subtotal
 */
?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><?= __('Your Order Details') ?></h4>
                </div>
                <div class="card-body">
                    <?php if (empty($cartItems) || count($cartItems) === 0): ?>
                        <div class="alert alert-warning">
                            <p>Your cart is empty. Please add some products before checking out.</p>
                            <?= $this->Html->link(
                                'Continue Shopping',
                                ['controller' => 'Products', 'action' => 'displayProducts'],
                                ['class' => 'btn btn-primary']
                            ) ?>
                        </div>
                    <?php else: ?>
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
                                <?php foreach ($cartItems as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-2" style="width: 40px; height: 40px;">
                                                    <?php
                                                    $imageUrl = $item->product->image_url ?
                                                        $this->Url->build('/') . $item->product->image_url :
                                                        $this->Url->build('/img/no-image.jpg');
                                                    ?>
                                                    <img src="<?= $imageUrl ?>" alt="<?= h($item->product->name) ?>" class="img-fluid rounded">
                                                </div>
                                                <div>
                                                    <strong><?= h($item->product->name) ?></strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>$<?= number_format($item->product->price, 2) ?></td>
                                        <td><?= $item->quantity ?></td>
                                        <td class="text-end">$<?= number_format($item->quantity * $item->product->price, 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th class="text-end">$<?= number_format($subtotal, 2) ?></th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <?php if (!empty($cartItems) && count($cartItems) > 0): ?>
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><?= __('Customer Information') ?></h4>
                    </div>
                    <div class="card-body">
                        <?= $this->Form->create($order) ?>
                        <div class="mb-3">
                            <?= $this->Form->control('customer_name', [
                                'class' => 'form-control',
                                'placeholder' => 'Your Name',
                                'required' => true,
                                'label' => ['class' => 'form-label']
                            ]) ?>
                        </div>
                        <div class="mb-3">
                            <?= $this->Form->control('customer_email', [
                                'class' => 'form-control',
                                'type' => 'email',
                                'placeholder' => 'Your Email',
                                'required' => true,
                                'label' => ['class' => 'form-label']
                            ]) ?>
                        </div>
                        <div class="mb-3">
                            <?= $this->Form->control('customer_phone', [
                                'class' => 'form-control',
                                'placeholder' => 'Your Phone Number',
                                'required' => true,
                                'label' => ['class' => 'form-label']
                            ]) ?>
                        </div>

                        <?= $this->Form->hidden('order_status', ['value' => 'pending']) ?>
                        <?= $this->Form->hidden('total_amount', ['value' => $subtotal]) ?>

                        <div class="d-grid gap-2">
                            <?= $this->Form->button(__('Place Order'), [
                                'class' => 'btn btn-primary btn-lg'
                            ]) ?>
                        </div>
                        <?= $this->Form->end() ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
