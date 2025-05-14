<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Contactus> $contactus
 */
?>
<div class="contactus index content">
    <!--    --><?php //= $this->Html->link(__('New Contactus'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Messages') ?></h3>

    <!-- Search and Filter Section -->
    <div class="search-filter-container">
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'search-filter-form']) ?>
        <div class="search-box">
            <?= $this->Form->control('search', [
                'label' => 'Search Messages',
                'placeholder' => 'Search by name, email or message content...',
                'value' => $this->request->getQuery('search'),
                'class' => 'form-control fs-4'
            ]) ?>
        </div>
        <div class="filter-options">
            <span class="filter-label"><?= __('Filter by:') ?></span>
            <?= $this->Form->select('read_status', [
                '' => 'All Status',
                '1' => 'Read',
                '0' => 'Unread'
            ], [
                'value' => $this->request->getQuery('read_status'),
                'class' => 'form-control fs-4'
            ]) ?>

            <?= $this->Form->select('contact_reason', [
                '' => 'All Reasons',
                'General Enquiry' => 'General Enquiry',
                'Product Information' => 'Product Information',
                'Wholesale Enquiry' => 'Wholesale Enquiry',
                'Feedback' => 'Feedback',
                'Order Issues' => 'Order Issues',
                'Other' => 'Other'
            ], [
                'value' => $this->request->getQuery('contact_reason'),
                'class' => 'form-control fs-4'
            ]) ?>

            <?= $this->Form->button(__('Apply Filter'), ['class' => 'button fs-4']) ?>
            <?= $this->Html->link(__('Reset'), ['action' => 'index'], ['class' => 'button button-clear fs-4']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>

    <div class="table-responsive fs-3">
        <table>
            <thead>
            <tr>
                <th><?= $this->Paginator->sort('name', 'Name') ?></th>
                <th><?= $this->Paginator->sort('email', 'Email') ?></th>
                <th><?= $this->Paginator->sort('contact_reason', 'About') ?></th>
                <th><?= $this->Paginator->sort('created', 'Date Created') ?></th>
                <th><?= $this->Paginator->sort('is_read', 'Contacted?') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($contactus as $contactus): ?>
                <tr>
                    <td><?= h($contactus->name) ?></td>
                    <td><?= h($contactus->email) ?></td>
                    <td><?= h($contactus->contact_reason) ?></td>
                    <td><?= h($contactus->created) ?></td>
                    <td>
                        <?php if ($contactus->is_read): ?>
                            ✅
                        <?php else: ?>
                            ❌
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <div class="hr-between-buttons">
                            <!--                        --><?php //= $this->Html->link(__('View'), ['action' => 'view', $contactus->id]) ?>
                            <?= $this->Html->link(__('View Details'), ['action' => 'edit', $contactus->id],['class'=>'button button-clear view-details fs-4']) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $contactus->id],
                                [
                                    'class' => 'button button-clear delete fs-4',
                                    'method' => 'delete',
                                    'confirm' => __("Are you sure you want to delete {0}'s message?", $contactus->name),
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
