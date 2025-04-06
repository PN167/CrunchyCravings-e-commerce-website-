<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Contactus> $contactus
 */
?>
<head>
    <style>
        .button{
            background-color: #F59648; border-color:#F59648
        }
        .button:hover{
            background-color: brown;
        }

        .button.button-clear.view-details{
            color: black;
        }

        .button.button-clear:hover{
            color:#F59648
        }
        .button.button-clear.delete{
            color: red;
        }

        .button.button-clear.delete:hover{
            color:#F59648;
        }
    </style>
</head>
<div class="contactus index content">
    <?php
    if ($this->Identity->isLoggedIn()) {
        echo $this->Html->link(
            'Logout',
            ['controller' => 'Auth', 'action' => 'logout'],
            ['class' => 'button']
        );
    }
    ?>

<!--    --><?php //= $this->Html->link(__('New Contactus'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Welcome to Dashboard! You can see all messages here') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
            <tr>
                <th><?= $this->Paginator->sort('id', 'ID') ?></th>
                <th><?= $this->Paginator->sort('name', 'Name') ?></th>
                <th><?= $this->Paginator->sort('email', 'Email') ?></th>
                <th><?= $this->Paginator->sort('created', 'Date Created') ?></th>
                <th><?= $this->Paginator->sort('is_read', 'Read Status') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($contactus as $contactus): ?>
                <tr>
                    <td><?= $this->Number->format($contactus->id) ?></td>
                    <td><?= h($contactus->name) ?></td>
                    <td><?= h($contactus->email) ?></td>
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
                        <?= $this->Html->link(__('View Detail'), ['action' => 'edit', $contactus->id],['class'=>'button button-clear view-details']) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $contactus->id],
                            [
                                'class' => 'button button-clear delete',
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $contactus->id),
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
