<!DOCTYPE html>
<html lang="en">
<head>
    <title></title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
<style>
    .carousel-control-prev,
    .carousel-control-next {
        top: 50%;
        transform: translateY(-50%);
        bottom: auto;
        width: auto;
        padding: 0 15px;
    }

    /* Optional: Make the buttons more visible */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        padding: 10px;
    }

    /* Optional: Make buttons larger */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 30px;
        height: 30px;
    }
    .carousel-caption {
        background-color: rgba(0, 0, 0, 0.5); /* semi-transparent black */
        padding: 15px 20px;
        border-radius: 10px;
        display: inline-block;
    }
</style>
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
                <div class="carousel-caption fs-2">
                    <h3>Lavosh Crackers</h3>
                    <p>Crispy Middle-Eastern crackers</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="img/slider2.jpg" class="d-block w-100" alt="Lavosh Hampers">
                <div class="carousel-caption fs-2">
                    <h3>Lavosh Hampers</h3>
                    <p>Grab some crackers to perfect your gift hampers</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="img/slider3.jpg" class="d-block w-100" alt="Lavosh Hampers">
                <div class="carousel-caption fs-2">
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
</body>
</html>
