<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>

    <div class="column column-80">
        <div class="products form content">
            <h3><?= __('Edit Product') ?></h3>
            <?= $this->Form->create($product, ['type' => 'file']) ?>
            <fieldset>
                <?= $this->Form->control('name');?>
                <div class="form-group">
                    <div class="product-image-container text-center position-relative overflow-hidden rounded" style="height: 180px; width: 180px; margin: 0 auto 15px auto;">
                        <?php if (!empty($product->image_url)) : ?>
                            <img src="<?= $this->Url->build('/' . $product->image_url) ?>"
                                 alt="<?= h($product->name) ?>"
                                 class="img-fluid rounded shadow-sm"
                                 style="object-fit: contain; max-width: 100%; max-height: 100%;">
                        <?php else : ?>
                            <div class="d-flex align-items-center justify-content-center bg-light border rounded h-100">
                                <i class="fas fa-image fa-3x text-muted"></i>
                                <span class="ms-2">No image available</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?= $this->Form->control('image_url', [
                        'type' => 'file',
                        'label' => __('Upload New Image'),
                        'required' => false,
                        'accept' => 'image/*'
                    ]) ?>
                </div>
                <?php

                    echo $this->Form->control('description');
                    echo $this->Form->control('price');
                    echo $this->Form->control('stock_quantity');
                    echo $this->Form->control('energy');
                    echo $this->Form->control('protein');
                    echo $this->Form->control('fat');
                    echo $this->Form->control('sugars');
                    echo $this->Form->control('ingredients');
                ?>
                <div class="form-group">
                <div class="label-section-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <label><?= __('Select Labels') ?></label>
                    <?= $this->Html->link(
                        __('Manage Product Labels'),
                        ['controller' => 'ProductLabels', 'action' => 'index'],
                        [
                            'class' => 'btn btn-outline-danger fs-4',
                            'style' => 'font-size: 0.9rem; padding: 5px 10px;',
                            'target' => '_blank'
                        ]
                    ) ?>
                </div>
                <?= $this->Form->control('product_labels._ids', [
                    'type' => 'select',
                    'multiple' => 'checkbox',
                    'options' => $productLabels,
                    'label' => false  // Remove the default label as we've added our own
                ]); ?>
        </div>

                <!-- Product Image Preview & Upload (moved here) -->


                <!-- Recommended Product Section -->
                <h5 class="mt-4"><?= __('Recommended Product (Optional)') ?></h5>

                <div class="form-group">
                    <div class="recommended-product-image-container text-center position-relative overflow-hidden rounded" style="height: 180px; width: 180px; margin: 0 auto 15px auto;">
                        <?php if (!empty($product->recommended_product_image)) : ?>
                            <img src="<?= $this->Url->build('/' . $product->recommended_product_image) ?>"
                                 alt="Recommended Product"
                                 class="img-fluid rounded shadow-sm"
                                 style="object-fit: contain; max-width: 100%; max-height: 100%;">
                        <?php else : ?>
                            <div class="d-flex align-items-center justify-content-center bg-light border rounded h-100">
                                <i class="fas fa-image fa-3x text-muted"></i>
                                <span class="ms-2">No recommended image</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?=$this->Form->control('recommended_product_image', [
                    'type' => 'file',
                    'label' => 'Upload Recommended Product Image'
                    ]); ?>
                    <?php
                    echo $this->Form->control('recommended_product_name', [
                        'label' => 'Recommended Product Name'
                    ]);
                    echo $this->Form->control('recommended_product_description', [
                        'label' => 'Recommended Product Description',
                        'type' => 'textarea'
                    ]);

                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit'),[
                        'class' => 'button text-capitalize fs-3'
                    ]) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
