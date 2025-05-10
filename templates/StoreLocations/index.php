<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\StoreLocation> $storeLocations
 */
?>
<div class="storeLocations index content">
    <?= $this->Html->link(__('New Store Location'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Store Locations') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('address') ?></th>
                    <th><?= $this->Paginator->sort('phone') ?></th>
                    <th><?= $this->Paginator->sort('active') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($storeLocations as $storeLocation): ?>
                <tr>
                    <td><?= $this->Number->format($storeLocation->id) ?></td>
                    <td><?= h($storeLocation->name) ?></td>
                    <td><?= h($storeLocation->address) ?></td>
                    <td><?= h($storeLocation->phone) ?></td>
                    <td><?= h($storeLocation->active) ?></td>
                    <td><?= h($storeLocation->created) ?></td>
                    <td><?= h($storeLocation->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $storeLocation->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $storeLocation->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $storeLocation->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $storeLocation->id),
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