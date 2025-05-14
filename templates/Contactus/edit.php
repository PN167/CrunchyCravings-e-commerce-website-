<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contactus $contactus
 */
?>

    <div class="row justify-content-center mt-5">
        <div class="column column-60">
            <div class="contactus view content">

                <?php
                $backIcon = '<i class="fa-solid fa-arrow-left"></i>';
                $backLink = $this->Html->link(
                    $backIcon,
                    ['action' => 'index'],
                    [
                        'escapeTitle' => false,
                        'class' => 'text-decoration-none me-2 fs-3',
                        'title' => __('Back'),
                    ],
                );
                ?>

                <h3 class="d-flex align-items-center fs-2">
                    <?= $backLink ?>
                    <span><?= __('Messages') ?></span>
                </h3>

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
                        <th><?= __('Reason') ?></th>
                        <td><?= h($contactus->contact_reason) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Date sent') ?></th>
                        <td><?= h($contactus->created) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Message') ?></th>
                        <td><?= nl2br(h($contactus->message)) ?></td>
                    </tr>
                </table>

                <?= $this->Form->create($contactus) ?>

                <fieldset>
                    <?= $this->Form->control('is_read', [
                        'label'   => __('Mark as Contacted'),
                        'type'    => 'checkbox',
                        'checked' => $contactus->is_read,
                        'class'   => 'form-check-input',
                    ]) ?>
                </fieldset>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <?= $this->Form->button(__('Update'), [
                            'class' => 'btn btn-success'
                        ]) ?>
                        <?= $this->Form->end() ?>
                    </div>

                    <div>
                        <?= $this->Form->postButton(
                            __('Delete'),
                            ['action' => 'delete', $contactus->id],
                            [
                                'confirm' => __('Are you sure you want to delete this message? This action cannot be undone.'),
                                'class'   => 'btn btn-outline-danger'
                            ]
                        ) ?>
                    </div>

                </div>

            </div>
    </div>
