<?php require __DIR__ . '/../layout/header.php'; ?>
<?php require __DIR__ . '/_nav.php'; ?>
<?php $errors = $errors ?? []; ?>
<?php $values = $values ?? ['username' => '', 'email' => '', 'role' => 'owner', 'full_name' => '', 'phone' => '']; ?>
<section class="form-card">
    <a class="back-link" href="index.php?route=admin/users">← Back to accounts</a>
    <p class="eyebrow">ACCOUNT MANAGEMENT</p><h1><?= e($title) ?></h1>
    <?php if ($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?php $userId = $userId ?? null; ?>
    <form method="post" action="index.php?route=<?= $userId === null ? 'admin/users/create' : 'admin/users/edit&amp;id=' . (int) $userId ?>" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Username<input name="username" maxlength="50" value="<?= e($values['username']) ?>" required></label>
        <label>Email address<input name="email" type="email" maxlength="100" value="<?= e($values['email']) ?>" required></label>
        <label>Role<select name="role" required>
            <option value="owner" <?= $values['role'] === 'owner' ? 'selected' : '' ?>>Owner</option>
            <option value="admin" <?= $values['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
        </select></label>
        <p class="small muted">Owner details are saved with owner accounts. Changing an owner to administrator retains their existing profile and records.</p>
        <label>Owner full name<input name="full_name" maxlength="100" value="<?= e($values['full_name'] ?? '') ?>"></label>
        <label>Owner phone<input name="phone" maxlength="20" value="<?= e($values['phone'] ?? '') ?>"></label>
        <label><?= $userId === null ? 'Initial password' : 'New password (leave blank to keep current)' ?><input name="password" type="password" minlength="8" maxlength="72" <?= $userId === null ? 'required' : '' ?> autocomplete="new-password"></label>
        <button class="button button-primary" type="submit"><?= $userId === null ? 'Create account' : 'Save account' ?></button>
    </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
