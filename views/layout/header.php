<?php
$flashMessage = take_flash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Manage your pets and pet care appointments.">
    <title><?= e($title ?? 'PetCare') ?> | PetCare</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php?route=home">
        <img class="brand-logo" src="assets/images/pet-care-logo.jpg" alt="PetCare">
    </a>
    <nav aria-label="Main navigation">
        <a href="index.php?route=home">Home</a>
        <?php if (current_user_id() !== null): ?>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="index.php?route=admin">Admin panel</a>
            <?php else: ?>
                <a href="index.php?route=pets">Pets</a>
                <a href="index.php?route=appointments">Appointments</a>
            <?php endif; ?>
            <a href="index.php?route=services">Services</a>
            <form class="inline-form" action="index.php?route=logout" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <button class="nav-button" type="submit">Sign out</button>
            </form>
        <?php else: ?>
            <a href="index.php?route=services">Services</a>
            <a href="index.php?route=login">Sign in</a>
            <a href="index.php?route=register">Create account</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <?php if ($flashMessage): ?>
        <div class="notice notice-<?= e($flashMessage['type']) ?>" role="status"><?= e($flashMessage['message']) ?></div>
    <?php endif; ?>
