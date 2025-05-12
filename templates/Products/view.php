<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
$this->setLayout('default')
?>
<div class="container my-5">
    <div class="card shadow border-0">
        <div class="card-body p-4">
            <div class="product-header mb-4">
                <h2 class="card-title text-center fw-bold mb-4" style="color: #8B4513; font-size: 3.5rem"><?= h($product->name) ?></h2>
                <?php if (!empty($product->product_labels)): ?>
                    <div class="product-labels text-center mb-5 fs-4">
                        <?php foreach ($product->product_labels as $label): ?>
                            <span class="text-muted rounded px-2 py-1 m-1 large fst-italic text-dark" style="background-color: lightgray"><?= h($label->label_name) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Image Column -->
                    <div class="col-lg-5 mb-4 mb-lg-0">
                        <div class="product-image-container text-center position-relative overflow-hidden rounded" style="height: 350px;">
                            <?php if (!empty($product->image_url)) : ?>
                                <img src="<?= $this->Url->build('/' . $product->image_url) ?>"
                                     alt="<?= h($product->name) ?>"
                                     class="img-fluid rounded shadow-sm"
                                     style="object-fit: cover; width: 100%; height: 100%;">
                            <?php else : ?>
                                <div class="d-flex align-items-center justify-content-center bg-light border rounded h-100">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                    <span class="ms-2">No image available</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Info Column -->
                    <div class="col-md-7">
                        <table class="table">
                            <tbody>
                            <tr>
                                <th class="bg-light fs-4 text-center align-middle" style="width: 30%;">
                                    <i class="fas fa-tag me-2"></i><?= __('Price') ?>
                                </th>
                                <td><span class="fw-bold text-danger fs-1">$<?= $this->Number->format($product->price) ?></span></td>
                            </tr>
                            <tr>
                                <th class="bg-light fs-4 text-center align-middle">
                                    <i class="fas fa-bolt me-2"></i><?= __('Energy') ?>
                                </th>
                                <td class="fs-3"><?= $product->energy ? $this->Number->format($product->energy) . ' kJ' : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light fs-4 text-center align-middle">
                                    <i class="fas fa-dumbbell me-2"></i><?= __('Protein') ?>
                                </th>
                                <td class="fs-3"><?= $product->protein ? $this->Number->format($product->protein) . ' g' : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light fs-4 text-center align-middle">
                                    <i class="fas fa-oil-can me-2"></i><?= __('Fat') ?>
                                </th>
                                <td class="fs-3"><?= $product->fat ? $this->Number->format($product->fat) . ' g' : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light fs-4 text-center align-middle">
                                    <i class="fas fa-candy-cane me-2"></i><?= __('Sugars') ?>
                                </th>
                                <td class="fs-3"><?= $product->sugars ? $this->Number->format($product->sugars) . ' g' : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light fs-4 text-center align-middle">
                                    <i class="fas fa-mortar-pestle me-2"></i><?= __('Ingredients') ?>
                                </th>
                                <td class="fs-3"><?= !empty($product->ingredients) ? h($product->ingredients) : 'N/A' ?></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'displayProducts']) ?>" class="btn btn-outline-secondary fs-4">
                        <i class="fas fa-arrow-left me-1"></i> Back to Products
                    </a>

                    <div class="d-flex">
                        <?php if ($product->stock_quantity > 0): ?>
                            <?= $this->Form->create(null, [
                                'url' => ['controller' => 'CartItems', 'action' => 'add'],
                                'class' => 'add-to-cart-form d-flex'
                            ]) ?>

                            <?= $this->Form->hidden('product_id', ['value' => $product->id]) ?>
                            <?= $this->Form->hidden('max_quantity', ['value' => $product->stock_quantity]) ?>

                            <div class="input-group me-2" style="width: 120px;">
                                <span class="input-group-text fs-5">Qty</span>
                                <?= $this->Form->number('quantity', [
                                    'class' => 'form-control fs-5',
                                    'min' => 1,
                                    'max' => $product->stock_quantity,
                                    'value' => 1,
                                    'id' => 'quantity-input-' . $product->id
                                ]) ?>
                            </div>

                            <button type="submit" class="btn btn-primary fs-4">
                                Add to Cart
                            </button>

                            <?= $this->Form->end() ?>
                        <?php else: ?>
                            <button class="btn btn-secondary fs-4" disabled>Out of Stock</button>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($product->stock_quantity > 0): ?>
                    <div class="text-end mt-2">
                        <small class="text-muted">
                            <?= $product->stock_quantity <= 5 ?
                                '<span class="text-danger">Only ' . $product->stock_quantity . ' left in stock!</span>' :
                                $product->stock_quantity . ' in stock' ?>
                        </small>
                    </div>
                <?php endif; ?>

                <!-- Description -->
                <div class="mt-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-secondary text-white py-3">
                            <h4 class="mb-0 fs-4"><i class="fas fa-align-left me-2"></i><?= __('Description') ?></h4>
                        </div>
                        <div class="card-body bg-light">
                            <div class="product-description fs-3 fst-italic">
                                <?= $this->Text->autoParagraph(h($product->description)); ?>
                            </div>
                        </div>
                    </div>
                </div>
        </div>

     <?php if (!empty($product->recommended_product)) : ?>
    <div class="mt-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-secondary text-white py-3">
                <h4 class="mb-0 fs-4 fw-bold">
                    <i class="fas fa-wine-glass-alt me-2"></i>Recommended Pairing
                </h4>
            </div>
            <div class="card-body bg-light">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-3 mb-md-0">
                        <?php if (!empty($product->recommended_product->image_url)) : ?>
                            <img src="<?= $this->Url->build('/' . $product->recommended_product->image_url, ['fullBase' => false]) ?>"
                                 alt="<?= h($product->recommended_product->name) ?>"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height: 250px; object-fit: cover;">
                        <?php else : ?>
                            <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="height: 250px;">
                                <i class="fas fa-image fa-2x text-muted"></i>
                                <span class="ms-2">No image available</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-8 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="fw-bold fs-3"><?= h($product->recommended_product->name) ?></h5>
                            <p class="fs-4"><?= h($product->recommended_product->description) ?></p>
                        </div>
                        <div class="d-flex justify-content-end mt-auto">
                            <a href="<?= $this->Url->build(['action' => 'view', $product->recommended_product->id]) ?>"
                               class="btn btn-outline-secondary fs-4 mt-3">
                                <i class="fas fa-arrow-right me-1"></i> View Recommended Product
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

    </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Quantity input validation for product detail page
                const quantityInput = document.getElementById('quantity-input-<?= $product->id ?>');

                if (quantityInput) {
                    const maxStock = <?= $product->stock_quantity ?>;

                    quantityInput.addEventListener('change', function() {
                        const value = parseInt(this.value);

                        if (isNaN(value) || value < 1) {
                            this.value = 1;
                        } else if (value > maxStock) {
                            this.value = maxStock;
                            alert('Sorry, only ' + maxStock + ' items are available in stock.');
                        }
                    });
                }

                // Prevent form submission when product is out of stock
                const addToCartForms = document.querySelectorAll('.add-to-cart-form');

                addToCartForms.forEach(form => {
                    form.addEventListener('submit', function(e) {
                        const productId = this.querySelector('input[name="product_id"]').value;
                        const quantityInput = this.querySelector('input[name="quantity"]');
                        const maxQuantityInput = this.querySelector('input[name="max_quantity"]');

                        if (maxQuantityInput) {
                            const quantity = parseInt(quantityInput.value);
                            const maxQuantity = parseInt(maxQuantityInput.value);

                            if (quantity > maxQuantity) {
                                e.preventDefault();
                                alert('Sorry, only ' + maxQuantity + ' items are available in stock.');
                                quantityInput.value = maxQuantity;
                            }
                        }
                    });
                });
            });
        </script>



