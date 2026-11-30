    <footer class="footer">
        <div class="container footer-content">
            <div class="footer-section brand-section">
                <a href="<?= BASE_URL ?>" class="brand-logo" style="margin-bottom: 1.5rem;">
                    <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Gloriolux - Luxury Soy Candles Calgary">
                    <span class="logo-text"><span class="logo-initial">G</span>LORIOLUX</span>
                </a>
                <p style="line-height: 1.8; opacity: 0.8; margin-top: 1rem;">Elevating everyday moments with artisanal, hand-poured luxury soy candles and premium gifting essentials in Calgary, AB.</p>
                <div class="social-links" style="margin-top: 2rem;">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
            <div class="footer-section links-section">
                <h3 style="color: var(--secondary-color); font-size: 1rem; text-transform: uppercase; letter-spacing: 2px;">Shop Collection</h3>
                <ul>
                    <li><a href="<?= BASE_URL ?>shop?category=1">Luxury Candles</a></li>
                    <li><a href="<?= BASE_URL ?>shop?category=2">Gifting Sets</a></li>
                    <li><a href="<?= BASE_URL ?>blog">Our Journal</a></li>
                </ul>
            </div>
            <div class="footer-section links-section">
                <h3 style="color: var(--secondary-color); font-size: 1rem; text-transform: uppercase; letter-spacing: 2px;">Support</h3>
                <ul>
                    <li><a href="<?= BASE_URL ?>shipping">Shipping Info</a></li>
                    <li><a href="<?= BASE_URL ?>faq">FAQ & Help</a></li>
                    <li><a href="<?= BASE_URL ?>contact">Contact Us</a></li>
                    <li><a href="<?= BASE_URL ?>about">About Us</a></li>
                    <li><a href="<?= BASE_URL ?>privacy">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="footer-section links-section">
                <h3 style="color: var(--secondary-color); font-size: 1rem; text-transform: uppercase; letter-spacing: 2px;">Contact</h3>
                <ul style="font-size: 0.9rem; opacity: 0.8;">
                    <li style="margin-bottom: 0.8rem;"><i class="fas fa-phone-alt" style="margin-right: 10px; color: var(--secondary-color);"></i> <?= htmlspecialchars($contact_phone) ?></li>
                    <li style="margin-bottom: 0.8rem;"><i class="fas fa-envelope" style="margin-right: 10px; color: var(--secondary-color);"></i> <?= htmlspecialchars($contact_email) ?></li>
                    <li style="margin-bottom: 0.8rem;"><i class="fas fa-map-marker-alt" style="margin-right: 10px; color: var(--secondary-color);"></i> <?= htmlspecialchars($contact_address) ?></li>
                </ul>
            </div>
            <div class="footer-section newsletter-section" style="padding: 0;">
                <h3 style="color: var(--secondary-color); font-size: 1rem; text-transform: uppercase; letter-spacing: 2px;">Newsletter</h3>
                <p style="font-size: 0.9rem; opacity: 0.8; margin-bottom: 1.5rem;">Join for exclusive launches and scenting tips.</p>
                <?php
                if (session_status() === PHP_SESSION_NONE) { session_start(); }
                if (isset($_SESSION['subscribe_msg'])): 
                    $msg_color = ($_SESSION['subscribe_status'] === 'success') ? '#d4edda' : '#f8d7da';
                    $text_color = ($_SESSION['subscribe_status'] === 'success') ? '#155724' : '#721c24';
                ?>
                    <div style="background:<?= $msg_color ?>; color:<?= $text_color ?>; padding:0.8rem; border-radius:5px; margin-bottom:1rem; font-size:0.85rem;">
                        <?= htmlspecialchars($_SESSION['subscribe_msg']) ?>
                    </div>
                <?php 
                    unset($_SESSION['subscribe_msg']);
                    unset($_SESSION['subscribe_status']);
                endif; 
                ?>
                <form action="<?= BASE_URL ?>subscribe" method="POST" class="newsletter-form">
                    <input type="email" name="email" placeholder="Email address" required style="font-size: 0.9rem;">
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p style="font-size: 0.8rem; opacity: 0.5;">&copy; <?php echo date('Y'); ?> Gloriolux Artisans. Serving Calgary, Airdrie, and surrounding Alberta regions. All rights reserved.</p>
            <p style="font-size: 0.8rem; margin-top: 0.5rem;"><button type="button" class="glx-cookie-settings" onclick="glxShowCookieBanner()">Cookie settings</button></p>
        </div>
    </footer>

    <!-- Cookie consent banner (Consent Mode v2). Decline is as easy as Accept; the choice is kept for 6 months. -->
    <div id="glx-cookie-banner" class="glx-cookie-banner" role="dialog" aria-live="polite" aria-label="Cookie choice" hidden>
        <p class="glx-cookie-text">We use Google Analytics cookies to see how visitors use this site, so we can improve it. They're only set if you accept. You can change your mind any time under "Cookie settings" at the bottom of the page. <a href="<?= BASE_URL ?>privacy" class="glx-cookie-link">Privacy policy</a></p>
        <div class="glx-cookie-actions">
            <button type="button" class="glx-cookie-btn glx-cookie-decline" data-consent="denied">Decline</button>
            <button type="button" class="glx-cookie-btn glx-cookie-accept" data-consent="granted">Accept</button>
        </div>
    </div>
    <style>
        .glx-cookie-banner { position: fixed; left: 16px; right: 16px; bottom: 16px; z-index: 10000; max-width: 720px; margin: 0 auto; background: #1f1b16; color: #f5efe6; border-radius: 12px; padding: 16px 18px; box-shadow: 0 8px 30px rgba(0,0,0,.25); display: flex; gap: 16px; align-items: center; font-size: 0.9rem; line-height: 1.5; }
        .glx-cookie-banner[hidden] { display: none; }
        .glx-cookie-text { margin: 0; flex: 1; }
        .glx-cookie-link { color: #e3c98f; text-decoration: underline; }
        .glx-cookie-actions { display: flex; gap: 10px; flex-shrink: 0; }
        .glx-cookie-btn { min-height: 44px; min-width: 96px; padding: 10px 18px; border-radius: 30px; font-size: 0.9rem; font-weight: 700; cursor: pointer; border: 2px solid #c9a96e; }
        .glx-cookie-decline { background: transparent; color: #f5efe6; }
        .glx-cookie-accept { background: #c9a96e; color: #1f1b16; }
        .glx-cookie-btn:focus-visible, .glx-cookie-settings:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }
        .glx-cookie-settings { background: none; border: 0; padding: 0; color: inherit; opacity: 0.7; text-decoration: underline; cursor: pointer; font: inherit; }
        @media (max-width: 600px) {
            .glx-cookie-banner { flex-direction: column; align-items: stretch; left: 8px; right: 8px; bottom: 8px; }
            .glx-cookie-actions .glx-cookie-btn { flex: 1; }
        }
    </style>
    <script>
    (function () {
        var banner = document.getElementById('glx-cookie-banner');
        function saved() {
            var v = null;
            try { v = localStorage.getItem('glx_consent'); } catch (e) {}
            if (!v) { var m = document.cookie.match(/(?:^|;\s*)glx_consent=(granted|denied)/); if (m) { v = m[1]; } }
            return v;
        }
        function save(choice) {
            try { localStorage.setItem('glx_consent', choice); } catch (e) {}
            document.cookie = 'glx_consent=' + choice + '; Max-Age=' + (60 * 60 * 24 * 182) + '; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
            if (choice === 'granted') {
                if (typeof window.glxLoadAnalytics === 'function') { window.glxLoadAnalytics(); }
            } else {
                if (typeof gtag === 'function') { gtag('consent', 'update', { analytics_storage: 'denied' }); }
                // Remove any Google Analytics cookies set earlier
                document.cookie.split(';').forEach(function (c) {
                    var name = c.split('=')[0].trim();
                    if (/^_ga/.test(name) || name === '_gid') {
                        [location.hostname, '.' + location.hostname.replace(/^www\./, '')].forEach(function (d) {
                            document.cookie = name + '=; Max-Age=0; Path=/; Domain=' + d;
                        });
                        document.cookie = name + '=; Max-Age=0; Path=/';
                    }
                });
            }
            banner.hidden = true;
        }
        window.glxShowCookieBanner = function () { banner.hidden = false; };
        banner.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-consent]');
            if (btn) { save(btn.getAttribute('data-consent')); }
        });
        if (!saved()) { banner.hidden = false; }
    })();
    </script>

    <script src="<?= BASE_URL ?>assets/js/main.js?v=<?php echo time(); ?>"></script>
    <?php 
    // Fetch custom footer scripts
    $stmt_f = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'custom_footer_scripts'");
    $f_scripts = $stmt_f->fetchColumn();
    if(!empty($f_scripts)) echo $f_scripts;
    ?>
</body>
</html>
