<?php
///**
// * @var \App\View\AppView $this
// * @var \App\Model\Entity\Product $product
// */
//?>
<!--<div class="row">-->
<!--    <aside class="column">-->
<!--        <div class="side-nav">-->
<!--            <h4 class="heading">--><?php //= __('Actions') ?><!--</h4>-->
<!--            --><?php //= $this->Html->link(__('Edit Product'), ['action' => 'edit', $product->id], ['class' => 'side-nav-item']) ?>
<!--            --><?php //= $this->Form->postLink(__('Delete Product'), ['action' => 'delete', $product->id], ['confirm' => __('Are you sure you want to delete # {0}?', $product->id), 'class' => 'side-nav-item']) ?>
<!--            --><?php //= $this->Html->link(__('List Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
<!--            --><?php //= $this->Html->link(__('New Product'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
<!--        </div>-->
<!--    </aside>-->
<!--    <div class="column column-80">-->
<!--        <div class="products view content">-->
<!--            <h3>--><?php //= h($product->name) ?><!--</h3>-->
<!--            <table>-->
<!--                <tr>-->
<!--                    <th>--><?php //= __('Name') ?><!--</th>-->
<!--                    <td>--><?php //= h($product->name) ?><!--</td>-->
<!--                </tr>-->
<!--                <tr>-->
<!--                    <th>--><?php //= __('Image Url') ?><!--</th>-->
<!--                    <td>--><?php //= h($product->image_url) ?><!--</td>-->
<!--                </tr>-->
<!--                <tr>-->
<!--                    <th>--><?php //= __('Id') ?><!--</th>-->
<!--                    <td>--><?php //= $this->Number->format($product->id) ?><!--</td>-->
<!--                </tr>-->
<!--                <tr>-->
<!--                    <th>--><?php //= __('Price') ?><!--</th>-->
<!--                    <td>--><?php //= $this->Number->format($product->price) ?><!--</td>-->
<!--                </tr>-->
<!--                <tr>-->
<!--                    <th>--><?php //= __('Stock Quantity') ?><!--</th>-->
<!--                    <td>--><?php //= $product->stock_quantity === null ? '' : $this->Number->format($product->stock_quantity) ?><!--</td>-->
<!--                </tr>-->
<!--                <tr>-->
<!--                    <th>--><?php //= __('Created') ?><!--</th>-->
<!--                    <td>--><?php //= h($product->created) ?><!--</td>-->
<!--                </tr>-->
<!--                <tr>-->
<!--                    <th>--><?php //= __('Modified') ?><!--</th>-->
<!--                    <td>--><?php //= h($product->modified) ?><!--</td>-->
<!--                </tr>-->
<!--            </table>-->
<!--            <div class="text">-->
<!--                <strong>--><?php //= __('Description') ?><!--</strong>-->
<!--                <blockquote>-->
<!--                    --><?php //= $this->Text->autoParagraph(h($product->description)); ?>
<!--                </blockquote>-->
<!--            </div>-->
<!--            <div class="related">-->
<!--                <h4>--><?php //= __('Related Product Label Associations') ?><!--</h4>-->
<!--                --><?php //if (!empty($product->product_label_associations)) : ?>
<!--                <div class="table-responsive">-->
<!--                    <table>-->
<!--                        <tr>-->
<!--                            <th>--><?php //= __('Product Id') ?><!--</th>-->
<!--                            <th>--><?php //= __('Label Id') ?><!--</th>-->
<!--                            <th class="actions">--><?php //= __('Actions') ?><!--</th>-->
<!--                        </tr>-->
<!--                        --><?php //foreach ($product->product_label_associations as $productLabelAssociation) : ?>
<!--                        <tr>-->
<!--                            <td>--><?php //= h($productLabelAssociation->product_id) ?><!--</td>-->
<!--                            <td>--><?php //= h($productLabelAssociation->label_id) ?><!--</td>-->
<!--                            <td class="actions">-->
<!--                                --><?php //= $this->Html->link(__('View'), ['controller' => 'ProductLabelAssociations', 'action' => 'view', $productLabelAssociation->product_id]) ?>
<!--                                --><?php //= $this->Html->link(__('Edit'), ['controller' => 'ProductLabelAssociations', 'action' => 'edit', $productLabelAssociation->product_id]) ?>
<!--                                --><?php //= $this->Form->postLink(
//                                    __('Delete'),
//                                    ['controller' => 'ProductLabelAssociations', 'action' => 'delete', $productLabelAssociation->product_id],
//                                    [
//                                        'method' => 'delete',
//                                        'confirm' => __('Are you sure you want to delete # {0}?', $productLabelAssociation->product_id),
//                                    ]
//                                ) ?>
<!--                            </td>-->
<!--                        </tr>-->
<!--                        --><?php //endforeach; ?>
<!--                    </table>-->
<!--                </div>-->
<!--                --><?php //endif; ?>
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->


<!DOCTYPE html>
<html lang="en">
<head>
    <title></title>

    <link rel="stylesheet" <?= $this->Html->css('styles') ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->

    <!-- jQuery Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <style>

        .btn.contact-us {
            background-color: #FFBE0F;
        }
        .btn.contact-us:hover{
            background-color: brown;
            color: white;
        }
        .custom-bg{
            background-color: lightgoldenrodyellow;
        }
        .navbar {
            width: 100vw;
            max-width: 100%;
            margin: 0;
            padding-left: 0;
            padding-right: 0;
        }
    </style>

</head>

<body>
<!-- Header Section -->
<nav class="navbar navbar-expand-lg custom-bg w-100" >
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
            <a class="navbar-brand" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'index']) ?>">
                <img src="../img/logo.jpg" alt="CrunchyCravings Logo" class="img-fluid" style="height: 50px;">
            </a>
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0"> <!-- mx-auto centers the navbar items -->
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'index']) ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view_products']) ?>">View Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'about_us']) ?>">About Us</a>
                </li>

            </ul>
            <a href="<?= $this->Url->build(['controller' => 'Contactus', 'action' => 'add']) ?>" class="btn contact-us btn-lg">Contact Us</a>
        </div>
    </div>

</nav>

<div class="products view-products content">
    <h3><?= __('Products') ?></h3>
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

    <!-- Pagination Controls -->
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
