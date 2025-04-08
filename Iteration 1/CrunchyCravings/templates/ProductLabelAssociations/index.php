<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ProductLabelAssociation> $productLabelAssociations
 */
?>
<div class="productLabelAssociations index content">
    <?= $this->Html->link(__('New Product Label Association'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Product Label Associations') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('product_id') ?></th>
                    <th><?= $this->Paginator->sort('label_id') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productLabelAssociations as $productLabelAssociation): ?>
                <tr>
                    <td><?= $productLabelAssociation->hasValue('product') ? $this->Html->link($productLabelAssociation->product->name, ['controller' => 'Products', 'action' => 'view', $productLabelAssociation->product->id]) : '' ?></td>
                    <td><?= $productLabelAssociation->hasValue('product_label') ? $this->Html->link($productLabelAssociation->product_label->label_name, ['controller' => 'ProductLabels', 'action' => 'view', $productLabelAssociation->product_label->id]) : '' ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $productLabelAssociation->product_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $productLabelAssociation->product_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $productLabelAssociation->product_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $productLabelAssociation->product_id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>