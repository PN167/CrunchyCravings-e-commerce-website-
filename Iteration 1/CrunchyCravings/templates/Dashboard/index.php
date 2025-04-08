<?php
?>
<div class="d-flex justify-content-center align-items-start vh-100" style="margin-top: 100px">
    <div class="text-center">
        <h1 style="font-size: 8rem; font-weight: bold;">Welcome back!</h1>
        <p style="font-size: x-large">You have <span style="color: red; font-weight: bold;"><?= h($unreadCount) ?></span> unread message<?= $unreadCount !== 1 ? 's' : '' ?>.</p>
    </div>
</div>

