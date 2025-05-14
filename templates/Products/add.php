<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 * @var array $productLabels
 * @var array $allProducts
 */
?>
<div class="row align-items-center justify-content-center mb-5">
    <aside class="column">
        <div class="side-nav">
<!--            --><?php //= $this->Html->link(__('List Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-60">
        <div class="products form content">
            <?= $this->Form->create($product, ['type' => 'file']) ?>
            <fieldset>
<!--                <legend>--><?php //= __('Add Product') ?><!--</legend>-->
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
                        'options' => $productLabels,
                        'label' => __('Select Labels'),
                        'style'     => 'margin-right: .75rem; transform: scale(1.2);',
                    ]);

                    echo '<h5 class="mt-4">' . __('Recommended Product (Optional)') . '</h5>';
                    echo $this->Form->control('recommended_product_id', [
                        'label' => 'Select Recommended Product',
                        'type' => 'select',
                        'options' => $allProducts,
                        'empty' => 'None',
                    ]);
                    ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
