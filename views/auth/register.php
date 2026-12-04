<?php require __DIR__ . '/../layout/header.php'; ?>
<?php require __DIR__ . '/welcome.php'; ?>
<dialog class="auth-dialog" open aria-labelledby="register-title">
    <button class="dialog-close" type="button" data-close-dialog aria-label="Close registration window">&times;</button>
    <div class="auth-dialog-content">
        <p class="eyebrow">GET STARTED</p>
        <h2 id="register-title">Create your account</h2>
        <p class="muted">Public registration creates a pet-owner account. Admin accounts are created separately.</p>
        <?php if (!empty($errors)): ?>
            <div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="post" action="index.php?route=register" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Username<input name="username" value="<?= e($values['username'] ?? '') ?>" minlength="3" maxlength="50" required autocomplete="username" autofocus></label>
            <label>Full name<input name="full_name" value="<?= e($values['full_name'] ?? '') ?>" maxlength="100" required autocomplete="name"></label>
            <label>Email address<input name="email" type="email" value="<?= e($values['email'] ?? '') ?>" maxlength="100" required autocomplete="email"></label>
            <label>Phone<input name="phone" type="tel" value="<?= e($values['phone'] ?? '') ?>" maxlength="20" required autocomplete="tel"></label>
            <label>Password<input name="password" type="password" minlength="8" required autocomplete="new-password"></label>
            <label>Confirm password<input name="confirm_password" type="password" minlength="8" required autocomplete="new-password"></label>
            <button class="button button-primary" type="submit">Create account</button>
        </form>
        <p class="form-note">Already registered? <a href="index.php?route=login">Sign in</a></p>
    </div>
</dialog>
<?php require __DIR__ . '/../layout/footer.php'; ?>
