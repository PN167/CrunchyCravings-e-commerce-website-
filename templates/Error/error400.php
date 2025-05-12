<?php
///**
// * @var \App\View\AppView $this
// * @var string $message
// * @var string $url
// */
//use Cake\Core\Configure;
//
//$this->layout = 'error';
//
//if (Configure::read('debug')) :
//    $this->layout = 'dev_error';
//
//    $this->assign('title', $message);
//    $this->assign('templateName', 'error400.php');
//
//    $this->start('file');
//    echo $this->element('auto_table_warning');
//    $this->end();
//endif;
//?>
<!--<h2>--><?php //= h($message) ?><!--</h2>-->
<!--<p class="error">-->
<!--    <strong>--><?php //= __d('cake', 'Error') ?><!--: </strong>-->
<!--    --><?php //= __d('cake', 'The requested address {0} was not found on this server.', "<strong>'{$url}'</strong>") ?>
<!--</p>-->
<div style="display: flex; justify-content: center; align-items: center; height: 70vh; text-align: center; flex-direction: column;">
    <h1 style="font-size: xxx-large; color: red">404-400 - Page Not Found</h1>
    <p style="font-size: large">Sorry, the page you are looking for could not be found.</p>
</div>

