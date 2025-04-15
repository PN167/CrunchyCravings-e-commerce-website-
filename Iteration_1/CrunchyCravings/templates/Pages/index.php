<!DOCTYPE html>
<html lang="en">
<head>
    <title></title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->

</head>

<body>

<div class="container mt-3 mb-3">
    <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <!-- Wrapper for slides -->
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/slider1.jpg" class="d-block w-100" alt="Lavosh Crackers">
                <div class="carousel-caption">
                    <h3>Lavosh Crackers</h3>
                    <p>Crispy crackers Middle-Eastern style</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="img/slider2.jpg" class="d-block w-100" alt="Lavosh Hampers">
                <div class="carousel-caption">
                    <h3>Lavosh Hampers</h3>
                    <p>A beautifully gourmet hamper with Lavosh crackers</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="img/slider3.jpg" class="d-block w-100" alt="Lavosh Hampers">
                <div class="carousel-caption">
                    <h3>Spread Suggestions</h3>
                    <p>Better with hummus & garlic sauce!</p>
                </div>
            </div>
        </div>

        <!-- Left and right controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

</div>
<<<<<<< HEAD:Iteration 1/CrunchyCravings/templates/Pages/index.php
<div class="d-flex justify-content-center align-items-start" style="">
    <div class="text-center">
        <h1 style="font-size: 8rem; font-weight: bold;">Our Best Sellers!</h1>
       </div>
</div>
<div class="container">
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 mb-4">
                <div class="card">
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
                    </div>
                    <div class="card-footer text-center">
                        <?= $this->Html->link(
                            '<i class="bi bi-eye me-1"></i>' . __('View Details'),
                            ['controller'=>'Products','action' => 'view', $product->id],
                            ['class' => 'btn btn-warning fw-bold', 'escape' => false]
                        ) ?> </div>
                </div>

            </div>

        <?php endforeach; ?>
    </div>
    <div class="text-center mt-5">
        <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'displayProducts']) ?>" class="btn btn-warning fw-bolder fs-1 mb-5 rounded-4">
            View More Products
        </a>
    </div>
</div>
=======
>>>>>>> 1bed95439048bb154fa722d9ef38545b1e94b329:Iteration_1/CrunchyCravings/templates/Pages/index.php
</body>
</html>
