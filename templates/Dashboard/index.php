<?php
?>
<div class="d-flex justify-content-center align-items-start" style="margin-top: 50px">
    <div class="text-center">
        <h2 class="fw-bolder display-1">Welcome back!</h2>
        <p style="font-size: x-large">You have <span style="color: red; font-weight: bold;"><?= h($unreadCount) ?></span> unread message<?= $unreadCount !== 1 ? 's' : '' ?>.</p>

        <?php if (isset($lowStockCount) && $lowStockCount > 0): ?>
            <p style="font-size: x-large">
                <span style="color: #dc3545; font-weight: bold;"><?= h($lowStockCount) ?></span> product<?= $lowStockCount !== 1 ? 's' : '' ?>
                <?= $lowStockCount !== 1 ? 'have' : 'has' ?> low inventory!
                <?= $this->Html->link('View inventory', ['controller' => 'Products', 'action' => 'index'],
                    ['class' => 'btn btn-outline-danger ms-2']) ?>
            </p>
        <?php endif; ?>
    </div>
</div>
