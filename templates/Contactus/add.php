<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contactus $contactus
 */
$this->layout = 'default';
?>


<div class="contactus form content" style="margin-top: 50px; max-width: 500px; margin-left: auto; margin-right: auto;">
    <?= $this->Form->create($contactus) ?>
    <fieldset>
        <legend class="fst-italic fs-4"><?= __('Please leave your enquiry/message and we will get in touch with you soon.') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo $this->Form->control('email');
                    echo $this->Form->control('message', [
                        'type' => 'textarea',
                        'style' => 'width: 100%; min-height: 150px;',
                        'label'=>'Your message (max 500 words)'
                    ]);
                ?>
    </fieldset>
    <?= $this->Recaptcha->display() ?>

    <div style="margin-top: 20px;">
        <?= $this->Form->button(__('Submit'),['class'=>'button']) ?>
        <?= $this->Html->link('Go to Homepage', ['controller' => 'Pages', 'action' => 'index'], ['class' => 'button button-clear']) ?>
    </div>

    <?= $this->Form->end() ?>

</div>



