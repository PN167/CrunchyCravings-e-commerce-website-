<?php
$this->layout = 'default';?>
<head>
    <style>
        .product-header-container {
            background-color: #f8f9fa; /* Light gray background */
            border-radius: 0.5rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            border: 1px solid #e0e0e0;
            max-width: 100%;
            padding-left: 1rem;
            padding-right: 1rem;
        }
    </style>
</head>
<body>
<!-- Header Section -->

<div class="product-header-container text-center my-4 py-4">
    <h2 class="text-center display-6 fw-bold mb-0"><?= __('Our Products') ?></h2>
</div>
<div class="products view-products content">

    <div class="mb-4 d-flex justify-content-end">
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
                                        <div class="card-footer text-center">
                                            <?= $this->Html->link(__('View Details'), ['action' => 'view', $product->id], ['class' => 'btn btn-primary']) ?>
                                        </div>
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
