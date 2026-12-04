<?php $serviceType = $serviceType ?? null; $values = $values ?? []; require __DIR__ . '/../layout/header.php'; ?>
<?php require __DIR__ . '/_nav.php'; ?>
<section class="form-card">
    <a class="back-link" href="index.php?route=admin/services">← Back to services</a>
    <p class="eyebrow">SERVICE CATALOGUE</p><h1><?= e($title) ?></h1>
    <?php if (!empty($errors)): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" action="index.php?route=<?= $serviceType === null ? 'admin/services/create' : 'admin/services/edit&amp;service_type=' . rawurlencode($serviceType) ?>" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Service ID<input name="service_type" maxlength="50" pattern="[a-z0-9][a-z0-9_-]*" value="<?= e($values['service_type']) ?>" <?= $serviceType === null ? 'required' : 'readonly' ?>></label>
        <p class="small muted">Use lowercase letters, numbers, underscores, or hyphens. The ID cannot be changed after creation because appointments reference it.</p>
        <label>Display name<input name="name" maxlength="100" value="<?= e($values['name']) ?>" required></label>
        <label>Description<textarea name="description" rows="4" maxlength="2000" required><?= e($values['description']) ?></textarea></label>
        <label>Icon or symbol<input name="icon" maxlength="10" value="<?= e($values['icon']) ?>" required></label>
        <button class="button button-primary" type="submit"><?= $serviceType === null ? 'Create service' : 'Save service' ?></button>
    </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
