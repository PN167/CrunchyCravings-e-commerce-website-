<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contactus $contactus
 */
?>

<div class="row justify-content-center mt-5">

    <div class="column column-80">
        <div class="contactus view content fs-2">
            <h3><?= __('Messages') ?></h3>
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
            <?php
            echo $this->Form->create($contactus);
            ?>
            <fieldset>
                <?php
                echo $this->Form->control('is_read', [
                    'label' => 'Mark as Contacted',
                    'type' => 'checkbox',
                    'checked' => $contactus->is_read
                ]);
                ?>
            </fieldset>
            <div class="d-flex justify-content-between mt-3">
                <div>
                    <?= $this->Form->button(__('Update'), [
                        'class' => 'button text-capitalize fs-3'
                    ]) ?>

                    <?= $this->Html->link(__('Back'),
                        ['action' => 'index'],
                        ['class' => 'text-secondary fs-3 ms-4']
                    ) ?>
                </div>

                <div>
                    <?= $this->Form->postLink(
                        __('Delete'),
                        ['action' => 'delete', $contactus->id],
                        [
                            'confirm' => __('Are you sure you want to delete this message? This action cannot be undone.'),
                            'class' => 'btn btn-outline-danger fs-4'
                        ]
                    ) ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->Form->end() ?>
        </div>
    </div>
</div>
