<?php
$stats = $stats ?? [];
require __DIR__ . '/../layout/header.php';
?>
<section class="admin-overview-hero">
    <div class="admin-overview-copy">
        <p class="eyebrow">ADMINISTRATION</p>
        <h1>Welcome, administrator.</h1>
        <p class="muted">Manage pets, appointments, accounts, and the PetCare service catalogue from this overview.</p>
        <a class="button button-primary" href="index.php?route=admin/appointments">Manage appointments</a>
    </div>
    <?php require __DIR__ . '/../home/gallery.php'; ?>
</section>
<?php require __DIR__ . '/_nav.php'; ?>
<section class="panel admin-records-panel">
    <p class="eyebrow">SYSTEM OVERVIEW</p>
    <h2>System records</h2>
    <div class="stats-grid">
        <article class="stat-card"><span class="muted">Accounts</span><strong><?= $stats['users'] ?? 0 ?></strong></article>
        <article class="stat-card"><span class="muted">Pets</span><strong><?= $stats['pets'] ?? 0 ?></strong></article>
        <article class="stat-card"><span class="muted">Appointments</span><strong><?= $stats['appointments'] ?? 0 ?></strong></article>
        <article class="stat-card"><span class="muted">Active services</span><strong><?= $stats['services'] ?? 0 ?></strong></article>
    </div>
</section>
<section class="panel admin-manage-panel">
    <div class="section-heading">
        <div><p class="eyebrow">QUICK MANAGEMENT</p><h2>Manage the system</h2></div>
    </div>
    <div class="admin-manage-grid">
        <a class="admin-manage-card" href="index.php?route=admin/appointments">
            <span class="admin-manage-icon" aria-hidden="true">▣</span>
            <div><h3>Appointments</h3><p>Schedule, update, confirm, and manage visits.</p></div>
            <span class="admin-manage-count"><?= $stats['appointments'] ?? 0 ?> records</span>
        </a>
        <a class="admin-manage-card" href="index.php?route=admin/pets">
            <span class="admin-manage-icon" aria-hidden="true">🐾</span>
            <div><h3>Pets</h3><p>Manage pet profiles and owner assignments.</p></div>
            <span class="admin-manage-count"><?= $stats['pets'] ?? 0 ?> records</span>
        </a>
        <a class="admin-manage-card" href="index.php?route=admin/users">
            <span class="admin-manage-icon" aria-hidden="true">♙</span>
            <div><h3>Accounts</h3><p>Manage owners, administrators, and access.</p></div>
            <span class="admin-manage-count"><?= $stats['users'] ?? 0 ?> accounts</span>
        </a>
        <a class="admin-manage-card" href="index.php?route=admin/services">
            <span class="admin-manage-icon" aria-hidden="true">✚</span>
            <div><h3>Services</h3><p>Edit the catalogue and active bookings.</p></div>
            <span class="admin-manage-count"><?= $stats['services'] ?? 0 ?> active</span>
        </a>
    </div>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
