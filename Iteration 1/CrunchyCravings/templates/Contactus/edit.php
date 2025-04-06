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
</head>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $contactus->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $contactus->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('Back'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="contactus form content">
            <h3><?= h($contactus->name) ?></h3>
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
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($contactus->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Date created') ?></th>
                    <td><?= h($contactus->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Message') ?></th>
                    <td><?= h($contactus->message) ?></td>
                </tr>
            <?= $this->Form->create($contactus) ?>
            <fieldset>
                <legend><?= __('Do you want to mark this message as read?') ?></legend>
                <?php
//                    echo $this->Form->control('name');
//                    echo $this->Form->control('email');
//                    echo $this->Form->control('message');
                    echo $this->Form->control('is_read',['label'=>'Yes']);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit'),['class'=>'button']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
