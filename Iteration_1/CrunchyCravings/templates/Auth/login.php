<?php
/**
 * @var \App\View\AppView $this
 */

use Cake\Core\Configure;

$debug = Configure::read('debug');

$this->layout = 'default';
$this->assign('title', 'Login');
?>
<head>
    <style>

        .button-primary{
            background-color: #F59648; border-color:#F59648
        }
        .button-primary:hover{
            background-color: brown;
        }
        .button.button-outline{
            color: brown;
            border-color: #F59648;
        }
        .button.button-outline:hover{
            background-color: brown;
            color: white;
        }

        .button.button-clear{
            color: brown;
        }

        .button.button-clear:hover{
            color:#F59648
        }
        </style>
</head>
<div class="d-flex justify-content-center align-items-start vh-100" style="margin-top: 100px">
<div class="container login">
    <div class="row">
        <div class="column column-50 column-offset-25">
            <div class="users form content">
<h2>Login</h2>
                <?= $this->Form->create() ?>

                <fieldset>


                    <?= $this->Flash->render() ?>

                    <?php
                    /*
                     * NOTE: regarding 'value' config in the login page form controls
                     * In this demo the email and password fields will be filled by demo account
                     * credentials when debug mode is on. You should NOT do that in your production
                     * systems. Also it's a good practice to clear (set password value to empty)
                     * in the view so when an error occurred with form validation, the password
                     * values are always cleared.
                     */
                    echo $this->Form->control('email', [
                        'type' => 'email',
                        'required' => true,
                        'autofocus' => true,

                    ]);
                    echo $this->Form->control('password', [
                        'type' => 'password',
                        'required' => true,

                    ]);
                    ?>
                </fieldset>

                <?= $this->Form->button('Login', ['class'=>'button-primary', 'style'=>'margin-top: 20px' ]) ?>
                <?= $this->Html->link('Forgot password?', ['controller' => 'Auth', 'action' => 'forgetPassword'], ['class' => 'button button-outline']) ?>
                <?= $this->Form->end() ?>

                <hr class="hr-between-buttons">

<!--                --><?php //= $this->Html->link('Register new user', ['controller' => 'Auth', 'action' => 'register'], ['class' => 'button button-clear']) ?>
                <?= $this->Html->link('Go to Homepage', ['controller' => 'Pages', 'action' => 'index'], ['class' => 'button button-clear']) ?>
            </div>
        </div>
    </div>
</div>
</div>
