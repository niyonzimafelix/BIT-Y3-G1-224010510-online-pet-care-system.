<?php require __DIR__ . '/../layout/header.php'; ?>
<?php require __DIR__ . '/_nav.php'; ?>
<?php $owners = isset($owners) && is_array($owners) ? $owners : []; ?>
<?php $petId = $petId ?? null; ?>
<?php $values = isset($values) && is_array($values) ? array_merge(['owner_id' => '', 'name' => '', 'species' => '', 'breed' => '', 'dob' => ''], $values) : ['owner_id' => '', 'name' => '', 'species' => '', 'breed' => '', 'dob' => '']; ?>
<section class="form-card">
    <a class="back-link" href="index.php?route=admin/pets">← Back to pets</a>
    <p class="eyebrow">PET RECORD MANAGEMENT</p><h1><?= e($title) ?></h1>
    <?php if (!empty($errors)): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?php if (!$owners): ?><div class="notice notice-error">Create an owner account before adding a pet.</div><?php endif; ?>
    <form method="post" action="index.php?route=<?= $petId === null ? 'admin/pets/create' : 'admin/pets/edit&amp;id=' . (int) $petId ?>" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Owner account<select name="owner_id" required>
            <?php foreach ($owners as $owner): ?>
                <option value="<?= (int) $owner['owner_id'] ?>" <?= (string) $values['owner_id'] === (string) $owner['owner_id'] ? 'selected' : '' ?>>
                    <?= e($owner['full_name']) ?> · <?= e($owner['email']) ?><?= !(bool) $owner['is_active'] ? ' (inactive account)' : '' ?>
                </option>
            <?php endforeach; ?>
        </select></label>
        <label>Pet name<input name="name" maxlength="100" value="<?= e($values['name']) ?>" required></label>
        <label>Species<input name="species" maxlength="50" value="<?= e($values['species']) ?>" required></label>
        <label>Breed<input name="breed" maxlength="100" value="<?= e($values['breed']) ?>"></label>
        <label>Date of birth<input name="dob" type="date" value="<?= e($values['dob']) ?>"></label>
        <button class="button button-primary" type="submit" <?= !$owners ? 'disabled' : '' ?>><?= $petId === null ? 'Create pet' : 'Save pet' ?></button>
    </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
