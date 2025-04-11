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
    <?= $this->Html->meta('icon') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">




    <?= $this->Html->css('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css'); ?>
    <?= $this->Html->css('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap'); ?>


    <?= $this->Html->script('scripts'); ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>
    <?= $this->Html->css('styles') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body{
            background-color: #EADDCA;
        }
        .nav-link:hover{
            text-decoration: underline;
        }
        .nav-custom-bg{
            background-color: #D2B48C;
        }
        .nav-link{
            color: black;
        }
</style>


</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light nav-custom-bg py-1">
    <div class="container px-5">
        <?= $this->Html->link(
            '<span class="fw-bolder text-danger-emphasis fs-1">Crunchy</span><span class="fw-bolder text-black fs-1">Cravings</span>',
            ['controller' => 'Pages', 'action' => 'index'],
            [
                'class' => 'navbar-brand',
                'escape' => false
            ]
        ); ?>
        <!--            --><?php //= $this->Html->link('Home', ['controller' => 'Pages', 'action' => 'display'], ['class' => 'default-title']); ?>


        <!--            <a class="navbar-brand" href="index.html"><span class="fw-bolder text-primary">Start Bootstrap</span></a>-->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav ms-auto mb-3 mb-lg-0 larger fw-bolder" style="font-size: small; padding-top: 10px">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'displayProducts']) ?>">View Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'aboutUs']) ?>">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="<?= $this->Url->build(['controller' => 'Contactus', 'action' => 'add']) ?>">Contact Us</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-fill"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-bright mx-auto">
                        <?php if ($this->Identity->isLoggedIn()): ?>
                            <li class="nav-item">
                                <?= $this->Html->link('<i class="fas fa-tachometer-alt"></i> Go to Dashboard',
                                    ['controller' => 'Dashboard', 'action' => 'index'],
                                    ['class' => 'nav-link',
                                        'style' => 'font-size:small; margin: 0 auto; padding-left: 10px',
                                        'escape'=>false]);?>
                            </li>
                            <li class="nav-item" style="font-size:small; margin: 0 auto; padding-left: 5px"><?= $this->Html->link('<i class="fas fa-sign-out-alt"></i> Logout',['controller' => 'Auth', 'action' => 'logout'], ['class' => 'nav-link','escape'=>false]);?></li>
                        <?php else: ?>
                            <li class="nav-item" style="font-size:small; margin: 0 auto; padding-left: 10px"><?= $this->Html->link('<i class="fas fa-sign-in-alt"></i> Login',['controller' => 'Auth', 'action' => 'Login'], ['class' => 'nav-link','escape'=>false]);?></li>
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
<footer class="bg-dark text-white py-3" style="font-size: medium">
    <div class="container d-flex justify-content-between">
        <span>© 2025 CrunchyCravings - By Team 17</span>
        <div>
            <a href="https://instagram.com" class="text-white me-4">
                <i class="bi bi-instagram"></i>
            </a>
            <a href="https://facebook.com"  class="text-white me-4">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="https://whatsapp.com"  class="text-white me-4">
                <i class="bi bi-whatsapp"></i>
            </a>
        </div>
    </div>
</footer>

</body>
</html>
