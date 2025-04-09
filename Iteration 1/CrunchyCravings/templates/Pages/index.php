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
                <img src="img/logo.jpg" alt="CrunchyCravings Logo" class="img-fluid" style="height: 50px;">
            </a>
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0"> <!-- mx-auto centers the navbar items -->
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'index']) ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view']) ?>">View Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'about_us']) ?>">About Us</a>
                </li>

            </ul>
            <a href="<?= $this->Url->build(['controller' => 'Contactus', 'action' => 'add']) ?>" class="btn contact-us btn-lg">Contact Us</a>
        </div>
    </div>

</nav>


<div class="container mt-3">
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
                    <h3>Suggestions spread</h3>
                    <p>Better when come with hummus, garlic sauce</p>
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

</body>
</html>
