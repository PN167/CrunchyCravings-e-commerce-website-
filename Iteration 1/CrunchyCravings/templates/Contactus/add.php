<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contactus $contactus
 */
$this->layout = 'default';
?>

<head>
    <style>

        .button-primary{
            background-color: #F59648; border-color:#F59648
        }
        .button-primary:hover{
            background-color: brown;
        }

        .button.button-clear{
            color: brown;
        }

        .button.button-clear:hover{
            color:#F59648
        }
    </style>
</head>

        <?= $this->Flash->render() ?>
        <div class="contactus form content" style="margin-top: 50px">
            <?= $this->Form->create($contactus) ?>
            <fieldset>
                <legend><?= __('Please leave your enquiry/message and we will get in touch with you soon.') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo $this->Form->control('email');
                    echo $this->Form->control('message');

                ?>
            </fieldset>
            <?= $this->Recaptcha->display() ?>

            <div style="margin-top: 20px;">
                <?= $this->Form->button(__('Submit'),['class'=>'button-primary']) ?>
                <?= $this->Html->link('Go to Homepage', ['controller' => 'Pages', 'action' => 'index'], ['class' => 'button button-clear']) ?>
            </div>

            <?= $this->Form->end() ?>


        </div>



