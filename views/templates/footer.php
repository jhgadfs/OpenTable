<footer class="site-footer">
    <div class="footer-content">
        <div class="footer-main">
            <div class="footer-brand-column">
                <a href="index.php" class="footer-logo">OpenTable</a>
                <p class="footer-tagline">
                    Good food, different cultures, all at one table.
                </p>
            </div>

            <div class="footer-column">
                <h2>Explore</h2>
                <a href="index.php?controller=product&action=index">Our menu</a>
                <a href="index.php?controller=home&action=index#story">Our story</a>
                <a href="#">Offers</a>
            </div>

            <div class="footer-column">
                <h2>Help</h2>
                <a href="#">Contact us</a>
                <a href="#">Delivery information</a>
                <a href="#">FAQs</a>
            </div>

            <div class="footer-column">
                <h2>Follow us</h2>
                <a href="#">Instagram</a>
                <a href="#">TikTok</a>
                <a href="#">X</a>
            </div>

            <div class="footer-newsletter">
                <h2>Stay in the loop</h2>
                <p>Receive news about our menu and special offers.</p>
                <form action="#" method="post">
                    <label for="footer-email">Email address</label>
                    <div class="newsletter-input">
                        <input type="email" id="footer-email" name="email" placeholder="you@example.com">
                        <button type="submit" aria-label="Subscribe">→</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> OpenTable. All rights reserved.</p>
            <div class="footer-legal-links">
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
                <a href="#">Cookies</a>
            </div>
            <span class="footer-language">English / EUR</span>
        </div>
    </div>
</footer>
