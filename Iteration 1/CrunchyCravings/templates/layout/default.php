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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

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
                        <i class="fa-solid fa-user"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-bright mx-auto">
                        <?php if ($this->Identity->isLoggedIn()): ?>
                            <li class="nav-item" style="font-size:small; margin: 0 auto; padding-left: 5px">
                                <?= $this->Html->link('<i class="fa-solid fa-house">Dashboard</i>',
                                    ['controller' => 'Dashboard', 'action' => 'index'],
                                    ['class' => 'nav-link', 'escape'=>false]);?>
                            </li>
                            <li class="nav-item" style="font-size:small; margin: 0 auto; padding-left: 5px"><?= $this->Html->link('<i class="fa-solid fa-right-from-bracket">Logout</i>',['controller' => 'Auth', 'action' => 'logout'], ['class' => 'nav-link','escape'=>false]);?></li>
                        <?php else: ?>
                            <li class="nav-item" style="font-size:small; margin: 0 auto; padding-left: 10px"><?= $this->Html->link('<i class="fa-solid fa-right-to-bracket">Login</i>',['controller' => 'Auth', 'action' => 'Login'], ['class' => 'nav-link','escape'=>false]);?></li>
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

<footer class="site-footer bg-dark text-white py-3" style="font-size: medium">
    <div class="container d-flex justify-content-between">
        <span>© <?= date('Y') ?> CrunchyCravings - By Team 17</span>
        <div>
            <a href="https://instagram.com" class="text-white me-4">
                <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="https://facebook.com"  class="text-white me-4">
                <i class="fa-brands fa-facebook"></i>
            </a>
            <a href="https://whatsapp.com"  class="text-white me-4">
                <i class="fa-brands fa-whatsapp"></i>
            </a>
        </div>
    </div>
</footer>

</body>
</html>
