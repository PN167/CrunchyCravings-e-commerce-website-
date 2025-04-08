<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductLabelAssociation $productLabelAssociation
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Product Label Association'), ['action' => 'edit', $productLabelAssociation->product_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Product Label Association'), ['action' => 'delete', $productLabelAssociation->product_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productLabelAssociation->product_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Product Label Associations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Product Label Association'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productLabelAssociations view content">
            <h3><?= h($productLabelAssociation->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Product') ?></th>
                    <td><?= $productLabelAssociation->hasValue('product') ? $this->Html->link($productLabelAssociation->product->name, ['controller' => 'Products', 'action' => 'view', $productLabelAssociation->product->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Product Label') ?></th>
                    <td><?= $productLabelAssociation->hasValue('product_label') ? $this->Html->link($productLabelAssociation->product_label->label_name, ['controller' => 'ProductLabels', 'action' => 'view', $productLabelAssociation->product_label->id]) : '' ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>