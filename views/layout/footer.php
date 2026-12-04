</main>
<?php $footerDisplayName = $_SESSION['display_name'] ?? null; ?>
<?php if (!is_string($footerDisplayName) || trim($footerDisplayName) === ''): $footerDisplayName = null; endif; ?>
<footer class="site-footer">
    <div class="footer-inner">
        <section class="footer-about" id="about">
            <a class="footer-brand" href="index.php?route=home">PawCare</a>
            <h2>About Us</h2>
            <p>We help pet owners find thoughtful care and manage the appointments that keep their companions happy and healthy.</p>
        </section>
        <section class="footer-links">
            <h2>Quick Links</h2>
            <a href="index.php?route=home">Home</a>
            <a href="index.php?route=services">Our Services</a>
            <?php if (current_user_id() !== null): ?>
                <a href="index.php?route=admin">Admin Panel</a>
            <?php endif; ?>
        </section>
        <section class="footer-contact">
            <h2>Contact Us</h2>
            <a href="https://wa.me/250793475456" target="_blank" rel="noopener noreferrer">
                <span class="footer-contact-label">WhatsApp</span> 0793475456
            </a>
            <a href="mailto:felixniyo@gmail.com">
                <span class="footer-contact-label">Email</span> felixniyo@gmail.com
            </a>
        </section>
        <section class="footer-social">
            <h2>Follow PawCare</h2>
            <div class="social-icons" aria-label="Social media">
                <span class="social-icon" role="img" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13h2.8v8h3.4z"/></svg>
                </span>
                <span class="social-icon" role="img" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle class="social-dot" cx="17.6" cy="6.8" r="1"/></svg>
                </span>
                <span class="social-icon" role="img" aria-label="TikTok">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.5 3h3.1c.2 2.2 1.4 3.8 3.4 4.5v3.2a9.3 9.3 0 0 1-3.4-1.2v6.2a6.1 6.1 0 1 1-6.1-6.1c.4 0 .8 0 1.2.1v3.4a2.8 2.8 0 1 0 1.8 2.6V3z"/></svg>
                </span>
                <span class="social-icon" role="img" aria-label="YouTube">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23 7.1a3 3 0 0 0-2.1-2.2C19 4.4 12 4.4 12 4.4s-7 0-8.9.5A3 3 0 0 0 1 7.1 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.9 3 3 0 0 0 2.1 2.2c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.2 31 31 0 0 0 .5-4.9 31 31 0 0 0-.5-4.9zM9.8 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                </span>
            </div>
        </section>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> PawCare. All rights reserved.</p>
        <?php if ($footerDisplayName !== null): ?>
            <div class="footer-account">
                <span>You’re logged in as <strong><?= e($footerDisplayName) ?></strong></span>
                <form action="index.php?route=logout" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button class="footer-logout" type="submit">Log out</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</footer>
</body>
</html>
