<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="page-heading">
    <div>
        <p class="eyebrow">CARE FOR EVERY STAGE</p>
        <h1>Our services</h1>
        <p class="muted">Choose the care your pet needs, then book a convenient visit.</p>
    </div>
</section>
<section class="service-grid">
    <?php $services = $services ?? []; ?>
    <?php $canBook = $canBook ?? false; ?>
    <?php foreach ($services as $service): ?>
        <article class="service-card">
            <div class="service-icon" aria-hidden="true"><?= e($service['icon']) ?></div>
            <p class="eyebrow">PETCARE SERVICE</p>
            <h2><?= e($service['name']) ?></h2>
            <p class="muted"><?= e($service['description']) ?></p>
            <?php if ($canBook): ?>
                <a class="button button-primary" href="index.php?route=appointments/create&amp;service=<?= e($service['service_type']) ?>">Book this service</a>
            <?php elseif (current_user_id() === null): ?>
                <a class="button button-primary" href="index.php?route=login">Sign in to book</a>
            <?php else: ?>
                <p class="small muted">Pet owners can book this service from an owner account.</p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
