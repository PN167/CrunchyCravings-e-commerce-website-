<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contactus $contactus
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
    </style>
    <title></title>
</head>

<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $contactus->id],
                ['confirm' => __('Are you sure you want to delete this message?')]
            ) ?>
            <?= $this->Html->link(__('Back'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="contactus view content">
            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($contactus->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($contactus->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('ID') ?></th>
                    <td><?= $this->Number->format($contactus->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Date created') ?></th>
                    <td><?= h($contactus->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Is Read?') ?></th>
                    <td><?= $contactus->is_read ? __('Yes') : __('No') ?></td>
                </tr>
                <tr>
                    <th><?= __('Message') ?></th>
                    <td><?= nl2br(h($contactus->message)) ?></td>
                </tr>
            </table>
            <?php
            echo $this->Form->create($contactus);
            ?>
            <fieldset>
                <?php
                echo $this->Form->control('is_read', [
                    'label' => 'Mark as Read',
                    'type' => 'checkbox',
                    'checked' => $contactus->is_read
                ]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Update Status'), ['class' => 'button']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
