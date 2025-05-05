<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'The CrunchyCravings';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon', '/img/favicon.ico') ?>

    <?= $this->Html->script('scripts'); ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>
    <?= $this->Html->css('styles') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light nav-custom-bg py-1">
    <div class="container px-5">
        <?= $this->Html->link(
            '<span class="fw-bolder text-danger-emphasis fs-1">Crunchy</span><span class="fw-bolder text-black fs-1">Cravings</span>',
            ['controller' => 'Pages', 'action' => 'index'],
            [
                'class' => 'navbar-brand',
                'escape' => false,
            ],
        ); ?>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-3 mb-lg-0 fw-bolder" style="font-size: medium; padding-top: 10px;">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'displayProducts']) ?>">
                        <i class="fa-solid fa-cookie-bite"></i> Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'aboutUs']) ?>">
                        <i class="fa-solid fa-circle-info"></i> About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Contactus', 'action' => 'add']) ?>">
                        <i class="fa-solid fa-envelope"></i> Contact Us
                    </a>
                </li>
                <?php if ($this->Identity->isLoggedIn()) : ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-circle-user"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-bright mx-4" style="min-width: 120px">

                            <li class="nav-item">
                                <?= $this->Html->link(
                                    '<i class="fa-solid fa-table-columns"></i> Dashboard',
                                    ['controller' => 'Dashboard', 'action' => 'index'],
                                    ['class' => 'nav-link',
                                        'style' => 'font-size:small; margin: 0 auto; padding-left: 10px',
                                    'escape' => false],
                                );?>
                            </li>
                            <li class="nav-item" style="font-size:small; margin: 0 auto; padding-left: 5px"><?= $this->Html->link('<i class="fa-solid fa-right-from-bracket"></i> Logout', ['controller' => 'Auth', 'action' => 'logout'], ['class' => 'nav-link','escape' => false]);?></li>
                <?php else : ?>
                            <li class="nav-item">
                                <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Auth', 'action' => 'Login']) ?>">
                                    <i class="fa-solid fa-right-to-bracket"></i> Login
                                </a>
                            </li> 
                <?php endif ?>
                    </ul>
                </li>

            </ul>
        </div>

    </div>
</nav>

<main class="main">
    <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
    </div>
</main>

<footer class="footer bg-dark text-white py-2 ">
    <div class="container mt-3">
        <div class="row align-items-center">
            <div class="col-md-4 mb-3 mb-md-0">

                <p><i class="fa-solid fa-location-dot me-1"></i> 23 CrunchyCravings Avenue, Toorak, 3142</p>
                <p><i class="fa-solid fa-phone me-1"></i> Phone No: 03 2323 2323</p>
                <p><i class="fa-solid fa-envelope me-1"></i> Email: CrunchyCravings.Melb@gmail.com</p>

                <p><i class="fa-solid fa-clock me-1"></i> <strong>Operating Hours:</strong></p>
                <ul class="list-unstyled ms-3 mb-0">
                <li>Mon–Fri: 9:00 AM – 5:00 PM</li>
                <li>Sat: 10:00 AM – 4:00 PM</li>
                <li>Sun: Closed</li>
                </ul>
            </div>
            <div class="col-md-4 mb-3 mb-md-0 text-center fs-4">
                <h2>CrunchyCravings</h2>
                <p>Middle-eastern lavosh crafted with love</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="mb-2 fs-3">
                    <a href="https://instagram.com" class="social-icon me-2" title="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://facebook.com" class="social-icon me-2" title="Facebook">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
                    <a href="https://whatsapp.com" class="social-icon" title="WhatsApp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
                <div class="mt-3">
                    <span>© <?= date('Y') ?> CrunchyCravings - By Team 17</span>
                </div>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
