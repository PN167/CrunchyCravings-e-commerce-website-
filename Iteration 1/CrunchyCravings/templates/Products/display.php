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
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'index']) ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'display']) ?>">View Products</a>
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
