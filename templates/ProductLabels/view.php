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
            <?= $this->Html->link(__('Edit Product Label'), ['action' => 'edit', $productLabel->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Product Label'), ['action' => 'delete', $productLabel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $productLabel->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Product Labels'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Product Label'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productLabels view content">
            <h3><?= h($productLabel->label_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Label Name') ?></th>
                    <td><?= h($productLabel->label_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($productLabel->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($productLabel->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($productLabel->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Label Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($productLabel->label_description)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>