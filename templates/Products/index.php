<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Product> $products
 */
?>
<div class="products index content">
    <?= $this->Html->link(__('New Product'), ['action' => 'add'], ['class' => 'button float-right fs-4']) ?>
    <h3><?= __('Products') ?></h3>

    <!-- Search and Filter Section -->
    <div class="search-filter-container">
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'search-filter-form']) ?>
        <div class="search-box">
            <?= $this->Form->control('search', [
                'label' => 'Search Products',
                'placeholder' => 'Search by name or description...',
                'value' => $this->request->getQuery('search'),
                'class' => 'form-control fs-4'
            ]) ?>
        </div>
        <div class="filter-options">
            <span class="filter-label"><?= __('Filter by:') ?></span>

            <?= $this->Form->select('stock_status', [
                '' => 'All Stock Status',
                'in_stock' => 'In Stock',
                'low_stock' => 'Low Stock (< 10)',
                'out_of_stock' => 'Out of Stock'
            ], [
                'value' => $this->request->getQuery('stock_status'),
                'class' => 'form-control fs-4'
            ]) ?>

            <?= $this->Form->button(__('Apply Filter'), ['class' => 'button fs-4']) ?>
            <?= $this->Html->link(__('Reset'), ['action' => 'index'], ['class' => 'button button-clear fs-4']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
            <tr>
                <th><?= $this->Paginator->sort('image_url','Image') ?></th>
                <th><?= $this->Paginator->sort('name') ?></th>
                <th><?= $this->Paginator->sort('price') ?></th>
                <th><?= $this->Paginator->sort('stock_quantity') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td>
                        <?php if (!empty($product->image_url)): ?>
                            <?= $this->Html->image(str_replace('img/', '', $product->image_url), [
                                'alt' => $product->name,
                                'style' => 'max-width: 100px; max-height: 100px;'
                            ]) ?>
                        <?php else: ?>
                            <em>No image</em>
                        <?php endif; ?>
                    </td>
                    <td><?= h($product->name) ?></td>
                    <td>$<?= $this->Number->format($product->price) ?></td>
                    <td>
                        <?php if ($product->stock_quantity !== null && $product->stock_quantity < 10): ?>
                            <span style="color: #dc3545; font-weight: bold;">
            <?= $this->Number->format($product->stock_quantity) ?>
        </span>
                        <?php else: ?>
                            <?= $product->stock_quantity === null ? '' : $this->Number->format($product->stock_quantity) ?>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <div class="hr-between-buttons">
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $product->id], [
                                'class' => 'button button-clear view-details fs-4'
                            ]) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $product->id],
                                [
                                    'class' => 'button button-clear delete fs-4',
                                    'method' => 'delete',
                                    'confirm' => __('Are you sure you want to delete this product: {0}?', $product->name),
                                ]
                            ) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
