<!DOCTYPE html>
<html lang="en">
<head>
    <title></title>

    <link rel="stylesheet" <?= $this->Html->css('styles') ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">

    <!-- jQuery Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<style>
    .btn.login{
        background-color: #F59648; color: #ffffff
    }
    .btn.login:hover{
        background-color: brown;
    }

    .btn.contact-us {
        background-color: #FFBE0F;
    }
    .btn.contact-us:hover{
        background-color: brown;
        color: white;
    }
</style>

</head>

<body>
<!-- Header Section -->
<div class="container mt-3">
    <div class="d-flex justify-content-between align-items-center">
        <!-- Logo (Left) -->
        <a href="javascript:location.reload();" class="d-inline-block">
            <img src="img/logo.jpg" alt="CrunchyCravings Logo" class="img-fluid" style="height: 100px;">
        </a>

        <!-- Welcome Text Container -->
        <div class="text-center">
            <h1 class="fw-bold m-0" style="color: #874E42">Welcome to CrunchyCravings</h1>
            <p class="text-muted mt-2" style="max-width: 600px; margin: 0 auto;">
                CrunchyCravings is a relatively new food-based startup business, founded by Mat & Sam (brothers)
                who aim to sell Middle Eastern style ‘Lavosh’ crackers/flatbread and hampers.
            </p>
        </div>

        <!-- Buttons (Right) -->
        <div class="d-flex align-items-center gap-2">
            <a href="<?= $this->Url->build(['controller' => 'Auth', 'action' => 'login']) ?>" class="btn login">Login</a>
            <a href="<?= $this->Url->build(['controller' => 'Contactus', 'action' => 'add']) ?>" class="btn contact-us" >Contact Us</a>
        </div>
    </div>
</div>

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
