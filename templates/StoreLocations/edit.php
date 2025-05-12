<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\StoreLocation $storeLocation
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $storeLocation->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $storeLocation->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Store Locations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="storeLocations form content">
            <?= $this->Form->create($storeLocation) ?>
            <fieldset>
                <legend><?= __('Edit Store Location') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo $this->Form->control('address');
                    echo $this->Form->control('phone');
                    echo $this->Form->control('business_hours');
                    echo $this->Form->control('active');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
