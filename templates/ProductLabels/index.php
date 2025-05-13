<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ProductLabel> $productLabels
 */
?>
<div class="productLabels index content">
    <?= $this->Html->link(__('New Product Label'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Product Labels') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('label_name') ?></th>
                    <th><?= $this->Paginator->sort('label_description','Description') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productLabels as $productLabel): ?>
                <tr>
                    <td><?= h($productLabel->label_name) ?></td>
                    <td><?= h($productLabel->label_description) ?></td>
                    <td class="actions">
                        <div class="hr-between-buttons">
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $productLabel->id], [
                                'class' => 'button button-clear view-details fs-4'
                            ]) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $productLabel->id],
                                [
                                    'class' => 'button button-clear delete fs-4',
                                    'method' => 'delete',
                                    'confirm' => __('Are you sure you want to delete this label: {0}?', $productLabel->label_name),
                                ]
                            ) ?>
                        </div>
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
