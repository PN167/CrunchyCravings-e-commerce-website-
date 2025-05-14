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
            <div class="card shadow mb-4 fs-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><?= __('Your Order Details') ?></h4>
                </div>
                <div class="card-body">
                    <?php if (empty($cartItems) || count($cartItems) === 0) : ?>
                        <div class="alert alert-warning">
                            <p>Your cart is empty. Please add some products before checking out.</p>
                            <?= $this->Html->link(
                                'Continue Shopping',
                                ['controller' => 'Products', 'action' => 'displayProducts'],
                                ['class' => 'btn btn-primary'],
                            ) ?>
                        </div>
                    <?php else : ?>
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
                                <?php foreach ($cartItems as $item) : ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-2" style="width: 60px; height: 60px;">
                                                    <?php
                                                    $imageUrl = $item->product->image_url ?
                                                        $this->Url->build('/') . $item->product->image_url :
                                                        $this->Url->build('/img/no-image.jpg');
                                                    ?>
                                                    <img src="<?= $imageUrl ?>" alt="<?= h($item->product->name) ?>" class="img-fluid rounded" style="max-height: 80%; max-width: 80%">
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
            <?php if (!empty($cartItems) && count($cartItems) > 0) : ?>
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><?= __('Customer Information') ?></h4>
                    </div>
                    <div class="card-body">
                        <?= $this->Form->create($order, ['url' => ['action' => 'add'], 'id' => 'checkout-form']) ?>
                        <div class="mb-3">
                            <?= $this->Form->control('customer_name', [
                                'class' => 'form-control fs-3',
                                'placeholder' => 'Your Name',
                                'required' => true,
                                'label' => ['class' => 'form-label fs-3'],
                            ]) ?>
                        </div>
                        <div class="mb-3">
                            <?= $this->Form->control('customer_email', [
                                'class' => 'form-control fs-3',
                                'type' => 'email',
                                'placeholder' => 'Your Email',
                                'required' => true,
                                'label' => ['class' => 'form-label fs-3'],
                            ]) ?>
                        </div>
                        <div class="mb-3">
                            <?= $this->Form->control('customer_phone', [
                                'class' => 'form-control fs-3',
                                'placeholder' => 'Your Phone Number',
                                'required' => true,
                                'label' => ['class' => 'form-label fs-3'],
                            ]) ?>
                        </div>

                        <div class="mb-3 fs-4">
                            <label class="form-label">Select Store Location for Pickup</label>

                            <div class="custom-dropdown">
                                <div class="dropdown-header form-control fs-4" id="selected-store">
                                    -- Select a pickup location --
                                </div>

                                <div class="dropdown-options border rounded">
                                    <?php foreach ($storeLocationsDetails as $location) : ?>
                                        <div class="dropdown-option p-2 border-bottom" data-store-id="<?= h($location->id) ?>">
                                            <p class="mb-1"><strong><?= h($location->name) ?></strong></p>
                                            <p class="mb-1 small"><i class="fas fa-map-marker-alt"></i> <?= h($location->address) ?></p>
                                            <p class="mb-1 small"><i class="fas fa-phone"></i> <?= h($location->phone) ?></p>
                                            <p class="mb-0 small"><i class="fas fa-clock"></i> <?= h($location->business_hours) ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Hidden field with required attribute -->
                                <input type="hidden" name="store_location_id" id="store-location-id" required value="">

                                <!-- Error message container -->
                                <div id="store-location-error" class="invalid-feedback" style="display: none;">
                                    Please select a store location
                                </div>
                            </div>
                        </div>

                        <?= $this->Form->hidden('order_status', ['value' => 'pending']) ?>
                        <?= $this->Form->hidden('total_amount', ['value' => $subtotal]) ?>

                        <div class="d-grid gap-2">
                            <?= $this->Form->button(__('Proceed to Payment'), [
                                'class' => 'btn btn-primary btn-lg fs-4',
                                'id' => 'submit-btn',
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

    .is-invalid {
        border-color: #dc3545 !important;
    }

    .invalid-feedback {
        display: none;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 80%;
        color: #dc3545;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('checkout-form');
        const header = document.getElementById('selected-store');
        const options = document.querySelector('.dropdown-options');
        const hiddenInput = document.getElementById('store-location-id');
        const errorDiv = document.getElementById('store-location-error');
        const submitBtn = document.getElementById('submit-btn');
        const phoneInput = document.getElementById('customer-phone');

        // Create a div for phone validation error messages
        const phoneErrorDiv = document.createElement('div');
        phoneErrorDiv.id = 'phone-error';
        phoneErrorDiv.className = 'invalid-feedback';
        phoneErrorDiv.textContent = 'Invalid Phone Number';
        phoneInput.parentNode.appendChild(phoneErrorDiv);

        // Set initial custom validity message for store location
        hiddenInput.setCustomValidity('Please select a store location');

        // Phone number validation function
        function validatePhone() {
            const phoneNumber = phoneInput.value.trim();
            const isValid = /^04\d{8}$/.test(phoneNumber);

            if (!isValid) {
                phoneInput.classList.add('is-invalid');
                phoneErrorDiv.style.display = 'block';
                phoneInput.setCustomValidity('Invalid Phone Number');
                return false;
            } else {
                phoneInput.classList.remove('is-invalid');
                phoneErrorDiv.style.display = 'none';
                phoneInput.setCustomValidity('');
                return true;
            }
        }

        // Add input event listener to phone field
        phoneInput.addEventListener('input', validatePhone);
        phoneInput.addEventListener('blur', validatePhone);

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

                // Clear any validation errors
                hiddenInput.setCustomValidity('');
                header.classList.remove('is-invalid');
                errorDiv.style.display = 'none';

                // Close the dropdown
                options.style.display = 'none';
            });
        });

        // Form validation
        form.addEventListener('submit', function(event) {
            let isValid = true;

            // Check if store location is selected
            if (!hiddenInput.value || hiddenInput.value === '0' || hiddenInput.value === '') {
                event.preventDefault();
                isValid = false;

                // Set custom validity message
                hiddenInput.setCustomValidity('Please select a store location');

                // Add error styling
                header.classList.add('is-invalid');
                header.style.borderColor = '#dc3545';
                errorDiv.style.display = 'block';

                // Scroll to the error
                header.scrollIntoView({behavior: 'smooth'});
            } else {
                // Clear any validation message
                hiddenInput.setCustomValidity('');
            }

            // Validate phone number
            if (!validatePhone()) {
                event.preventDefault();
                isValid = false;

                // If this is the first error, scroll to it
                if (hiddenInput.value && hiddenInput.value !== '0' && hiddenInput.value !== '') {
                    phoneInput.scrollIntoView({behavior: 'smooth'});
                }
            }

            return isValid;
        });

        // When focusing on the dropdown header, show error if already attempted submission
        header.addEventListener('focus', function() {
            if (!hiddenInput.value && header.classList.contains('is-invalid')) {
                errorDiv.style.display = 'block';
            }
        });
    });
</script>
