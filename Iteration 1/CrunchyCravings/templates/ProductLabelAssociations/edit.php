<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductLabelAssociation $productLabelAssociation
 * @var string[]|\Cake\Collection\CollectionInterface $products
 * @var string[]|\Cake\Collection\CollectionInterface $productLabels
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $productLabelAssociation->product_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $productLabelAssociation->product_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Product Label Associations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productLabelAssociations form content">
            <?= $this->Form->create($productLabelAssociation) ?>
            <fieldset>
                <legend><?= __('Edit Product Label Association') ?></legend>
                <?php
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
