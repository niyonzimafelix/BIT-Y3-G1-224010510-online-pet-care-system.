<?php require __DIR__ . '/../layout/header.php'; ?>
<?php $errors = $errors ?? []; ?>
<?php $petId = $petId ?? null; ?>
<?php $values = array_merge(['name' => '', 'species' => '', 'breed' => '', 'dob' => ''], $values ?? []); ?>
<section class="form-card">
    <a class="back-link" href="index.php?route=pets">← Back to pets</a>
    <p class="eyebrow">PET PROFILE</p><h1><?= e($title) ?></h1>
    <?php if ($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" action="index.php?route=<?= $petId === null ? 'pets/create' : 'pets/edit&amp;id=' . (int) $petId ?>" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Pet name<input name="name" value="<?= e($values['name']) ?>" maxlength="100" required></label>
        <label>Species<input name="species" value="<?= e($values['species']) ?>" maxlength="50" placeholder="Dog, cat, rabbit…" required></label>
        <label>Breed <span class="muted">(optional)</span><input name="breed" value="<?= e($values['breed']) ?>" maxlength="100"></label>
        <label>Date of birth <span class="muted">(optional)</span><input name="dob" type="date" value="<?= e($values['dob']) ?>" max="<?= e(date('Y-m-d')) ?>"></label>
        <button class="button button-primary" type="submit"><?= $petId === null ? 'Save pet' : 'Update pet' ?></button>
    </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
