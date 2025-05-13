<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 * @var \Cake\Collection\CollectionInterface $cartItems
 * @var float $subtotal
 */
?>
<?php $this->setlayout('default');?>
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
                        <?= $this->Form->create($order, ['url' => ['action' => 'add']]) ?>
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
                        <div class="mb-3">
                            <label class="form-label">Select Store Location for Pickup</label>

                            <div class="custom-dropdown">
                                <div class="dropdown-header form-control" id="selected-store">
                                    -- Select a pickup location --
                                </div>

                                <div class="dropdown-options border rounded">
                                    <?php foreach ($storeLocationsDetails as $location): ?>
                                        <div class="dropdown-option p-2 border-bottom" data-store-id="<?= h($location->id) ?>">
                                            <p class="mb-1"><strong><?= h($location->name) ?></strong></p>
                                            <p class="mb-1 small"><i class="fas fa-map-marker-alt"></i> <?= h($location->address) ?></p>
                                            <p class="mb-1 small"><i class="fas fa-phone"></i> <?= h($location->phone) ?></p>
                                            <p class="mb-0 small"><i class="fas fa-clock"></i> <?= h($location->business_hours) ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <?= $this->Form->hidden('store_location_id', ['id' => 'store-location-id']) ?>
                            </div>
                        </div>

                        <?= $this->Form->hidden('order_status', ['value' => 'pending']) ?>
                        <?= $this->Form->hidden('total_amount', ['value' => $subtotal]) ?>

                        <div class="d-grid gap-2">
                            <?= $this->Form->button(__('Proceed to Payment'), [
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
<style>
    .custom-dropdown {
        position: relative;
    }

    .dropdown-header {
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .dropdown-header:after {
        content: '▼';
        margin-left: 8px;
    }

    .dropdown-options {
        display: none;
        position: absolute;
        width: 100%;
        max-height: 300px;
        overflow-y: auto;
        z-index: 1000;
        background-color: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .dropdown-option {
        cursor: pointer;
    }

    .dropdown-option:hover {
        background-color: #f8f9fa;
    }

    .dropdown-option:last-child {
        border-bottom: none !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.getElementById('selected-store');
        const options = document.querySelector('.dropdown-options');
        const hiddenInput = document.getElementById('store-location-id');

        // Toggle dropdown when header is clicked
        header.addEventListener('click', function() {
            options.style.display = options.style.display === 'block' ? 'none' : 'block';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.custom-dropdown')) {
                options.style.display = 'none';
            }
        });

        // Handle option selection
        const dropdownOptions = document.querySelectorAll('.dropdown-option');
        dropdownOptions.forEach(function(option) {
            option.addEventListener('click', function() {
                // Get the store ID and name
                const storeId = this.getAttribute('data-store-id');
                const storeName = this.querySelector('strong').textContent;

                // Update the header text
                header.textContent = storeName;

                // Update the hidden input value
                hiddenInput.value = storeId;

                // Close the dropdown
                options.style.display = 'none';

                // Trigger validation if needed
                hiddenInput.dispatchEvent(new Event('change'));
            });
        });
    });
</script>
