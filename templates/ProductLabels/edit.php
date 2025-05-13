<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductLabel $productLabel
 */
?>
    <div class="column column-80">
        <div class="productLabels form content">
            <h3><?= __('Edit Product Label') ?></h3>
            <?= $this->Form->create($productLabel) ?>
            <fieldset>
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
