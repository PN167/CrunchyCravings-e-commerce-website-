<?php
?>
<nav class="top-nav">
    <div class="top-nav-title">
       <a>Test</a>
    </div>
    <div class="top-nav-links">

        <?= $this->Html->link(__('Contact Us'), ['controller' => 'Contactus', 'action' => 'index']) ?>



    </div>
</nav>

<h1>Welcome back</h1>
<p>You have <?= h($unreadCount) ?> unread message<?= $unreadCount !== 1 ? 's' : '' ?>.</p>

