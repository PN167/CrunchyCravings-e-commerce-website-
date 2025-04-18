<?php
$this->layout = 'default';?>
<body>
<!-- Header Section -->

<div class="product-header-container text-center my-4 py-4">
    <h2 class="text-center display-6 fw-bold mb-0"><?= __('Our Products') ?></h2>
</div>

<div class="products view-products content">

    <div class="mb-4 d-flex justify-content-end">
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'form-inline d-flex align-items-center']) ?>
        <div class="input-group position-relative">
            <?= $this->Form->control('search', [
                'label' => false,
                'value' => $this->request->getQuery('search'),
                'class' => 'form-control pe-5',
                'placeholder' => 'Search products...',
                'id' => 'search-input'
            ]) ?>
            <div class="input-group-append">
                <?= $this->Form->button(__('Search'), ['class' => 'btn btn-outline-secondary fw-bolder']) ?>
            </div>
            <?php if (!empty($this->request->getQuery('search'))): ?>
                <a href="<?= $this->Url->build(['action' => 'displayProducts'] + array_diff_key($this->request->getQueryParams(), ['search' => ''])) ?>"
                   class="position-absolute text-danger"
                   style="right: 75px; top: 50%; transform: translateY(-50%); text-decoration: none; font-size: 1.2rem;"
                   title="Clear Search">
                    <i class="fas fa-times-circle"></i>
                </a>
            <?php endif; ?>
        </div>
        <?= $this->Form->end() ?>

        <div class="dropdown me-3 ms-3">
            <button class="btn btn-outline-secondary dropdown-toggle fw-bolder" type="button" id="labelDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            <div class="dropdown-menu p-2" style="min-width: 250px;" aria-labelledby="labelDropdown">
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'label-filter-form']) ?>

                <?php
                // Preserve existing query params
                $existingParams = $this->request->getQueryParams();
                foreach ($existingParams as $key => $value) {
                    if ($key !== 'labels' && $key !== 'page') {
                        echo $this->Form->hidden($key, ['value' => $value]);
                    }
                }
                ?>

                <div class="mb-2">
                    <?php foreach ($labels as $id => $labelName): ?>
                        <div class="form-check">
                            <?= $this->Form->checkbox('labels[]', [
                                'value' => $id,
                                'id' => 'label-' . $id,
                                'checked' => in_array($id, (array)$this->request->getQuery('labels')),
                                'class' => 'form-check-input'
                            ]) ?>
                            <label class="form-check-label" for="label-<?= $id ?>"><?= h($labelName) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex justify-content-between">
                    <?= $this->Form->button(__('Apply Filters'), ['class' => 'btn btn-sm btn-primary', 'id' => 'applyFilters']) ?>
                    <a href="<?= $this->Url->build(['action' => 'displayProducts'] + ['?' => array_diff_key($existingParams, array_flip(['labels', 'page']))]) ?>" class="btn btn-sm btn-outline-secondary">Clear</a>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
        <div class="dropdown">
        <button class="btn btn-outline-secondary dropdown-toggle fw-bolder" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-sort"></i> Sort by
        </button>
        <ul class="dropdown-menu" aria-labelledby="sortDropdown">
            <li><a class="dropdown-item" href="?sort=name&direction=asc">Name (A-Z)</a></li>
            <li><a class="dropdown-item" href="?sort=name&direction=desc">Name (Z-A)</a></li>
            <li><a class="dropdown-item" href="?sort=price&direction=asc">Price (Low to High)</a></li>
            <li><a class="dropdown-item" href="?sort=price&direction=desc">Price (High to Low)</a></li>
        </ul>
    </div>

    </div>
    <div class="row row-cols-1 row-cols-md-4 g-4">
        <?php foreach ($products as $product): ?>
            <div class="col">
                <a href="<?= $this->Url->build(['action' => 'view', $product->id]) ?>" class="text-decoration-none text-dark">
                    <div class="card h-100 product-card">
                        <?php if (!empty($product->image_url)): ?>
                            <img src="<?= $this->Url->build('/' . $product->image_url) ?>"
                                 class="card-img-top"
                                 alt="<?= h($product->name) ?>"
                                 style="height: 200px; width: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div class="card-img-top d-flex justify-content-center align-items-center text-muted"
                                 style="height: 200px; width: 100%; background-color: #f8f9fa;">
                                <em>No image</em>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title text-center fw-bolder fs-1"><?= h($product->name) ?></h5>
                            <p class="card-text text-center fs-5"><?= h($product->description) ?></p>
                            <p class="card-text text-center fs-2 text-danger"><strong>$<?= $this->Number->format($product->price) ?></strong></p>
                            <?php if (!empty($product->product_labels)): ?>
                                <div class="product-labels text-center mt-2">
                                    <?php foreach ($product->product_labels as $label): ?>
                                        <span class="text-muted rounded px-2 py-1 m-1 large fs-4 fst-italic text-dark" style="background-color: lightgray"><?= h($label->label_name) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer text-center">
                            <span class="btn btn-warning fw-bold">
                                <i class="bi bi-eye me-1"></i><?= __('View Details') ?>
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($this->Paginator->total() > 1): ?>
        <div class="paginator">
            <ul class="pagination">
                <?= $this->Paginator->first('<< ' . __('first')) ?>
                <?= $this->Paginator->prev('< ' . __('previous')) ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next(__('next') . ' >') ?>
                <?= $this->Paginator->last(__('last') . ' >>') ?>
            </ul>

        </div>
    <?php endif; ?>


</body>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('.label-filter-form');
        const applyBtn = document.getElementById('applyFilters');

        applyBtn.addEventListener('click', function (e) {
            const checkboxes = form.querySelectorAll('input[type="checkbox"][name="labels[]"]');
            const isChecked = Array.from(checkboxes).some(cb => cb.checked);

            if (!isChecked) {
                e.preventDefault(); // Stop the form from submitting
                alert('Please select at least one label to filter.');
            }
        });
    });
</script>
</html>
