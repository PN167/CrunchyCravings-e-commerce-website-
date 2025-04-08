<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductLabelAssociation $productLabelAssociation
 * @var \Cake\Collection\CollectionInterface|string[] $products
 * @var \Cake\Collection\CollectionInterface|string[] $productLabels
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Product Label Associations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productLabelAssociations form content">
            <?= $this->Form->create($productLabelAssociation) ?>
            <fieldset>
                <legend><?= __('Add Product Label Association') ?></legend>
                <?php
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
