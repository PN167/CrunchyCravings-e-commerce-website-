<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contactus $contactus
 */
$this->layout = 'default';
?>


<div class="contactus form content fs-3" style="margin-top: 50px; max-width: 800px; margin-left: auto; margin-right: auto;">
    <?= $this->Form->create($contactus) ?>
    <fieldset>
        <legend class="fst-italic fs-2 mb-4"><?= __('Please leave your enquiry/message and we will get in touch with you soon.') ?></legend>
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
    <div class="mt-3 mb-3">
    <?= $this->Recaptcha->display() ?>
    </div>
    <div>
        <?= $this->Form->button(__('Submit'),['class'=>'button fs-3']) ?>
        <?= $this->Html->link('Go to Homepage', ['controller' => 'Pages', 'action' => 'index'], ['class' => 'button button-clear fs-4']) ?>
    </div>

    <?= $this->Form->end() ?>

</div>



