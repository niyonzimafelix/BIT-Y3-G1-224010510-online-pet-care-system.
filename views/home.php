<?php require __DIR__ . '/layout/header.php'; ?>
<?php if (!empty($owner)): ?>
    <section class="home-owner-hero">
        <div class="home-owner-copy">
            <p class="eyebrow">YOUR PET CARE HOME</p>
            <h1>Welcome back, <?= e($owner['full_name']) ?>.</h1>
            <p class="muted">Everything you need to keep your pets happy, healthy, and cared for.</p>
            <div class="auth-actions">
                <a class="button button-primary" href="index.php?route=pets/create">＋ Add a pet</a>
                <a class="button button-light" href="index.php?route=appointments/create">Book a visit</a>
            </div>
        </div>
        <?php require __DIR__ . '/home/gallery.php'; ?>
    </section>
    <section class="overview-grid" aria-label="Your pet care overview">
        <a class="overview-card" href="index.php?route=pets">
            <span class="overview-icon" aria-hidden="true">🐾</span>
            <span class="muted">Pets in your care</span>
            <strong><?= count($pets ?? []) ?></strong>
            <span>View pet profiles →</span>
        </a>
        <a class="overview-card" href="index.php?route=appointments">
            <span class="overview-icon" aria-hidden="true">▣</span>
            <span class="muted">Appointments</span>
            <strong><?= count($appointments ?? []) ?></strong>
            <span>View your visits →</span>
        </a>
        <a class="overview-card" href="index.php?route=services">
            <span class="overview-icon" aria-hidden="true">✚</span>
            <span class="muted">Available services</span>
            <strong><?= (int) ($serviceCount ?? count($services ?? [])) ?></strong>
            <span>Explore care options →</span>
        </a>
    </section>
    <section class="panel">
        <div class="section-heading">
            <div><p class="eyebrow">COMING UP</p><h2>Upcoming appointments</h2></div>
            <a href="index.php?route=appointments">All appointments →</a>
        </div>
        <?php if (!empty($upcomingAppointments)): ?>
            <div class="upcoming-list">
                <?php foreach ($upcomingAppointments as $appointment): ?>
                    <article class="upcoming-item">
                        <div>
                            <h3><?= e($appointment['pet_name']) ?> · <?= e($appointment['service_name']) ?></h3>
                            <p class="muted small"><?= e(date('M j, Y · g:i A', strtotime($appointment['appointment_date']))) ?></p>
                        </div>
                        <span class="status status-<?= e($appointment['status']) ?>"><?= e(ucfirst($appointment['status'])) ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>No upcoming appointments. Explore services and book a visit when your pet needs care.</p>
                <a href="index.php?route=services">Explore services →</a>
            </div>
        <?php endif; ?>
    </section>
<?php else: ?>
    <?php require __DIR__ . '/auth/welcome.php'; ?>
<?php endif; ?>
<?php require __DIR__ . '/layout/footer.php'; ?>
