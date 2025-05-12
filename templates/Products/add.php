<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="products form content">
            <?= $this->Form->create($product, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Add Product') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo $this->Form->control('description');
                    echo $this->Form->control('price');
                    echo $this->Form->control('stock_quantity');
                    echo $this->Form->control('energy');
                    echo $this->Form->control('protein');
                    echo $this->Form->control('fat');
                    echo $this->Form->control('sugars');
                    echo $this->Form->control('ingredients');
                    echo $this->Form->control('image_url', ['type' => 'file']);

                    echo $this->Form->control('product_labels._ids', [
                        'type' => 'select',
                        'multiple' => 'checkbox',
                        'options' => $productLabels, // List of labels from ProductLabels table
                        'label' => __('Select Labels')
                    ]);
                ?>

                <h5 class="mt-4"><?= __('Recommended Product (Optional)') ?></h5>
                <?php
                    echo $this->Form->control('recommended_product_name', [
                        'label' => 'Recommended Product Name'
                    ]);
                    echo $this->Form->control('recommended_product_description', [
                        'label' => 'Recommended Product Description',
                        'type' => 'textarea'
                    ]);
                    echo $this->Form->control('recommended_product_image', [
                        'type' => 'file',
                        'label' => 'Upload Recommended Product Image'
                    ]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
