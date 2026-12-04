<?php
$adminRoute = is_string($_GET['route'] ?? null) ? $_GET['route'] : 'admin';
?>
<aside class="admin-nav" aria-label="Administration">
    <div class="admin-nav-heading">
        <span class="admin-nav-mark" aria-hidden="true">PC</span>
        <div><strong>PetCare</strong><span>Admin panel</span></div>
    </div>
    <nav class="admin-links">
        <a class="<?= $adminRoute === 'admin' ? 'active' : '' ?>" href="index.php?route=admin"><span aria-hidden="true">⌂</span> Overview</a>
        <a class="<?= str_starts_with($adminRoute, 'admin/users') ? 'active' : '' ?>" href="index.php?route=admin/users"><span aria-hidden="true">♙</span> Accounts</a>
        <a class="<?= str_starts_with($adminRoute, 'admin/pets') ? 'active' : '' ?>" href="index.php?route=admin/pets"><span aria-hidden="true">🐾</span> Pets</a>
        <a class="<?= str_starts_with($adminRoute, 'admin/appointments') ? 'active' : '' ?>" href="index.php?route=admin/appointments"><span aria-hidden="true">▣</span> Appointments</a>
        <a class="<?= str_starts_with($adminRoute, 'admin/services') ? 'active' : '' ?>" href="index.php?route=admin/services"><span aria-hidden="true">✚</span> Services</a>
    </nav>
</aside>