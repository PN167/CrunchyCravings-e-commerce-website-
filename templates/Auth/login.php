<?php
/**
 * @var \App\View\AppView $this
 */

use Cake\Core\Configure;

$debug = Configure::read('debug');

$this->layout = 'default';
$this->assign('title', 'Login');
?>

<div class="d-flex justify-content-center align-items-start vh-100" style="margin-top: 100px">
<div class="container login">
    <div class="row">
        <div class="column column-50 column-offset-25">
            <div class="users form content fs-3">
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
<div class="mt-4">
                <?= $this->Form->button('Login', ['class'=>'button fs-3' ]) ?>
                <?= $this->Html->link('Forgot password?', ['controller' => 'Auth', 'action' => 'forgetPassword'], ['class' => 'button button-clear fs-4']) ?>
                <?= $this->Form->end() ?>
</div>
                <hr class="hr-between-buttons">

<!--                --><?php //= $this->Html->link('Register new user', ['controller' => 'Auth', 'action' => 'register'], ['class' => 'button button-clear']) ?>
                <?= $this->Html->link('Go to Homepage', ['controller' => 'Pages', 'action' => 'index'], ['class' => 'button button-clear fs-4']) ?>
            </div>
        </div>
    </div>
</div>
</div>
