<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CrunchyCravings - About Us</title>
    <!-- Bootstrap CSS -->
    <style>
        .timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            width: 2px;
            background: #dee2e6;
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -1px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 50px;
        }

        .timeline-item::after {
            content: '';
            display: table;
            clear: both;
        }

        .timeline-content {
            position: relative;
            width: 45%;
            padding: 20px;
            border-radius: 6px;
            background: #f8f9fa;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .timeline-item:nth-child(odd) .timeline-content {
            float: left;
        }

        .timeline-item:nth-child(even) .timeline-content {
            float: right;
        }

        .timeline-dot {
            position: absolute;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: #ff6b6b;
            left: 50%;
            top: 25px;
            margin-left: -7px;
        }

        .timeline-date {
            display: inline-block;
            font-weight: bold;
            margin-bottom: 10px;
            color: #ff6b6b;
        }

        @media (max-width: 767px) {
            .timeline::before {
                left: 40px;
            }

            .timeline-content {
                width: calc(100% - 90px);
                float: right !important;
            }

            .timeline-dot {
                left: 40px;
            }
        }

        .hero-section {
            background-color: #f8f7f2;
            padding: 60px 0;
        }

        .about-section {
            padding: 50px 0;
        }

        .values-section {
            background-color: #f8f7f2;
            padding: 50px 0;
        }
    </style>
</head>
<body>
<?php $this->setlayout('default');?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bolder mb-5" style="font-size: xx-large">About Us</h1>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="lead fs-3">
                    At CrunchyCravings, we believe that the simplest moments can be made extraordinary — and it starts with a satisfying crunch.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- About Section -->
<div class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="mb-4 text-center fs-1 fw-bold mb-4">Our Story</h2>
                <p class="fs-3">
                    Founded on a love for real ingredients and authentic flavour, CrunchyCravings is a proud Australian brand specialising in artisan lavosh crackers. Whether you're hosting a dinner party, assembling the perfect cheeseboard, or just need a wholesome snack, our lavosh crackers are crafted to elevate every bite.
                </p>
                <p class="fs-3">
                    We're passionate about bringing people together through food that's both delicious and beautifully made. That's why every cracker is baked with care using locally sourced ingredients, time-honoured recipes, and no artificial preservatives.
                </p>
            </div>
            <div class="col-lg-6">
                <img src="../img/slider1.jpg" alt="CrunchyCravings artisan crackers" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</div>


<!-- Timeline Section -->
<section class="py-5">
    <div class="container hero-section">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="mb-4 fs-1 fw-bold">Our Journey</h2>
                <p class="fs-3">From humble beginnings to where we are today - the CrunchyCravings story.</p>
            </div>
        </div>

        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content fs-3 ms-5">
                    <span class="timeline-date">2018</span>
                    <h4>The Beginning</h4>
                    <p>CrunchyCravings was born in a small home kitchen in Sydney, with our founder testing recipes and sharing them with friends and family.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content fs-3 me-5">
                    <span class="timeline-date ">2019</span>
                    <h4>First Market Stall</h4>
                    <p>We launched our first market stall at local farmers markets, introducing our artisan lavosh to the community.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content fs-3 ms-5">
                    <span class="timeline-date ">2021</span>
                    <h4>Expanding Production</h4>
                    <p>Moved to our first dedicated production kitchen and expanded our range of flavors.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content fs-3 me-5">
                    <span class="timeline-date">2022</span>
                    <h4>National Distribution</h4>
                    <p>Started distributing our products to specialty grocers and food stores across Australia.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content fs-3 ms-5">
                    <span class="timeline-date">Today</span>
                    <h4>Growing with Purpose</h4>
                    <p>Continuing to innovate and expand while staying true to our values of quality, sustainability, and community.</p>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>
