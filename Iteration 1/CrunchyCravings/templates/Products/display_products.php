<?php
$this->layout = 'default';?>

<body>
<!-- Header Section -->


<div class="products view-products content">
    <h3><?= __('Products') ?></h3>
    <div class="mb-4">
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'form-inline']) ?>
        <div class="input-group">
            <?= $this->Form->control('search', [
                'label' => false,
                'value' => $this->request->getQuery('search'),
                'class' => 'form-control',
                'placeholder' => 'Search products...'
            ]) ?>
            <div class="input-group-append">
                <?= $this->Form->button(__('Search'), ['class' => 'btn btn-outline-secondary']) ?>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <?php if (!empty($product->image_url)): ?>
                        <img src="<?= $this->Url->build('/' . $product->image_url) ?>" class="card-img-top" alt="<?= h($product->name) ?>" style="max-height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top" style="height: 200px; background-color: #f8f9fa; display: flex; justify-content: center; align-items: center;">
                            <em>No image</em>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= h($product->name) ?></h5>
                        <p class="card-text"><?= h($product->description) ?></p>
                        <p class="card-text"><strong>A$<?= $this->Number->format($product->price) ?></strong></p>
                    </div>
                    <!--                    <div class="card-footer text-center">-->
                    <!--                        --><?php //= $this->Html->link(__('View Details'), ['action' => 'view', $product->id], ['class' => 'btn btn-primary']) ?>
                    <!--                    </div>-->
                </div>
            </div>
        <?php endforeach; ?>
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


</body>
</html>
