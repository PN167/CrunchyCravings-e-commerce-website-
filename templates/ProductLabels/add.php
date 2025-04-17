<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductLabel $productLabel
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Product Labels'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productLabels form content">
            <?= $this->Form->create($productLabel) ?>
            <fieldset>
                <legend><?= __('Add Product Label') ?></legend>
                <?php
                    echo $this->Form->control('label_name');
                    echo $this->Form->control('label_description');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
