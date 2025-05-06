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
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'displayProducts']) ?>" class="btn btn-outline-secondary fs-4">
                        <i class="fas fa-arrow-left me-1"></i> Back to Products
                    </a>
                </div>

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

        <?php if (!empty($product->recommended_product_name)) : ?>
    <div class="mt-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-warning text-dark py-3">
                <h4 class="mb-0 fs-4"><i class="fas fa-thumbs-up me-2"></i>Recommended Product</h4>
            </div>
            <div class="card-body bg-light">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-3 mb-md-0">
                        <?php if (!empty($product->recommended_product_image)) : ?>
                            <img src="<?= h($product->recommended_product_image) ?>"
                                 alt="Recommended Product"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height: 250px; object-fit: cover;">
                        <?php else : ?>
                            <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="height: 250px;">
                                <i class="fas fa-image fa-2x text-muted"></i>
                                <span class="ms-2">No image available</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-8">
                        <h5 class="fw-bold fs-3"><?= h($product->recommended_product_name) ?></h5>
                        <p class="fs-4"><?= h($product->recommended_product_description) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

    </div>



