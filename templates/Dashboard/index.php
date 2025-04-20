<?php
?>
<div class="d-flex justify-content-center align-items-start" style="margin-top: 50px">
    <div class="text-center">
        <h2 class="fw-bolder display-1">Welcome back!</h2>
        <p style="font-size: x-large">You have <span style="color: red; font-weight: bold;"><?= h($unreadCount) ?></span> unread message<?= $unreadCount !== 1 ? 's' : '' ?>.</p>
    </div>
</div>

