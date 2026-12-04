<?php require __DIR__ . '/../layout/header.php'; ?>
<?php require __DIR__ . '/welcome.php'; ?>
<dialog class="auth-dialog" open aria-labelledby="login-title">
    <button class="dialog-close" type="button" data-close-dialog aria-label="Close sign in window">&times;</button>
    <div class="auth-dialog-content">
        <p class="eyebrow">WELCOME BACK</p>
        <h2 id="login-title">Sign in to PetCare</h2>
        <p class="muted">Pet owners and administrators can sign in here.</p>
        <?php if (!empty($error)): ?><div class="notice notice-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="index.php?route=login" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Email address<input name="email" type="email" value="<?= e($email ?? '') ?>" maxlength="100" required autocomplete="email" autofocus></label>
            <label>Password<input name="password" type="password" required autocomplete="current-password"></label>
            <button class="button button-primary" type="submit">Sign in</button>
        </form>
        <p class="form-note">New to PetCare? <a href="index.php?route=register">Create an account</a></p>
    </div>
</dialog>
<?php require __DIR__ . '/../layout/footer.php'; ?>
