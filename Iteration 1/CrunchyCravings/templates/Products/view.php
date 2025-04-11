<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Product'), ['action' => 'edit', $product->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Product'), ['action' => 'delete', $product->id], ['confirm' => __('Are you sure you want to delete # {0}?', $product->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Product'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="products view content">
            <h3><?= h($product->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($product->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Image Url') ?></th>
                    <td><?= h($product->image_url) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($product->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Price') ?></th>
                    <td><?= $this->Number->format($product->price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Stock Quantity') ?></th>
                    <td><?= $product->stock_quantity === null ? '' : $this->Number->format($product->stock_quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('Engery') ?></th>
                    <td><?= !empty($product->energy) ? $this->Number->format($product->energy) : 'N/A' ?></td>
                </tr>
                <tr>
                    <th><?= __('Protein') ?></th>
                    <td><?= !empty($product->protetin) ? $this->Number->format($product->protein) : 'N/A' ?></td>
                </tr>
                <tr>
                    <th><?= __('Fat') ?></th>
                    <td><?= !empty($product->fat) ? $this->Number->format($product->fat) : 'N/A' ?></td>
                </tr>
                <tr>
                    <th><?= __('Sugars') ?></th>
                    <td><?= !empty($product->sugars) ? $this->Number->format($product->sugars) : 'N/A' ?></td>
                </tr>
                <tr>
                    <th><?= __('Ingredients') ?></th>
                    <td><?= !empty($product->ingredients) ? $this->Number->format($product->ingredients) : 'N/A' ?></td>
                </tr>

            </table>
            <div class="text">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($product->description)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Product Label Associations') ?></h4>
                <?php if (!empty($product->product_label_associations)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Product Id') ?></th>
                            <th><?= __('Label Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($product->product_label_associations as $productLabelAssociation) : ?>
                        <tr>
                            <td><?= h($productLabelAssociation->product_id) ?></td>
                            <td><?= h($productLabelAssociation->label_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'ProductLabelAssociations', 'action' => 'view', $productLabelAssociation->product_id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'ProductLabelAssociations', 'action' => 'edit', $productLabelAssociation->product_id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'ProductLabelAssociations', 'action' => 'delete', $productLabelAssociation->product_id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $productLabelAssociation->product_id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


