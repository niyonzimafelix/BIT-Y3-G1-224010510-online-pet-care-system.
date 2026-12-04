<section class="auth-welcome">
    <div class="auth-welcome-copy">
        <p class="eyebrow">ONLINE PET CARE</p>
        <h1>Better care for every pet.</h1>
        <p class="muted">Keep pet profiles, care visits, and more organized in one place.</p>
        <div class="auth-actions">
            <?php if (current_user_id() === null): ?>
                <a class="button button-primary" href="index.php?route=login">Sign in</a>
                <a class="button button-light" href="index.php?route=register">Create an account</a>
            <?php elseif (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a class="button button-primary" href="index.php?route=admin">Admin panel</a>
                <a class="button button-light" href="index.php?route=services">View services</a>
            <?php else: ?>
                <a class="button button-primary" href="index.php?route=pets">My pets</a>
                <a class="button button-light" href="index.php?route=appointments/create">Book a visit</a>
            <?php endif; ?>
        </div>
    </div>
    <?php require __DIR__ . '/../home/gallery.php'; ?>
</section>
