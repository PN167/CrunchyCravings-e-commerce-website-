<?php
///**
// * @var \App\View\AppView $this
// * @var string $message
// * @var string $url
// */
//use Cake\Core\Configure;
//use Cake\Error\Debugger;
//
//$this->layout = 'error';
//
//if (Configure::read('debug')) :
//    $this->layout = 'dev_error';
//
//    $this->assign('title', $message);
//    $this->assign('templateName', 'error500.php');
//
//    $this->start('file');
//?>
<?php //if ($error instanceof Error) : ?>
<!--    --><?php //$file = $error->getFile() ?>
<!--    --><?php //$line = $error->getLine() ?>
<!--    <strong>Error in: </strong>-->
<!--    --><?php //= $this->Html->link(sprintf('%s, line %s', Debugger::trimPath($file), $line), Debugger::editorUrl($file, $line)); ?>
<?php //endif; ?>
<?php
//    echo $this->element('auto_table_warning');
//
//    $this->end();
//endif;
//?>
<!--<h2>--><?php //= __d('cake', 'An Internal Error Has Occurred.') ?><!--</h2>-->
<!--<p class="error">-->
<!--    <strong>--><?php //= __d('cake', 'Error') ?><!--: </strong>-->
<!--    --><?php //= h($message) ?>
<!--</p>-->
<div style="display: flex; justify-content: center; align-items: center; height: 70vh; text-align: center; flex-direction: column;">
    <h1 style="font-size: xxx-large; color: red">404-500 - Page Not Found</h1>
    <p style="font-size: large">Sorry, the page you are looking for could not be found.</p>
</div>
