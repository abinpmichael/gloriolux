<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!isset($_SESSION['currency'])) {
    $_SESSION['currency'] = 'CAD';
}
require_once __DIR__.'/db.php';

// Fetch SEO, Contact & Tracking Scripts
$stmt_seo = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('gtm_header_code', 'gtm_body_code', 'ga_tracking_id', 'custom_footer_scripts', 'contact_email', 'contact_phone', 'contact_address')");
$all_settings = $stmt_seo->fetchAll(PDO::FETCH_KEY_PAIR);
$gtm_h = $all_settings['gtm_header_code'] ?? '';
$gtm_b = $all_settings['gtm_body_code'] ?? '';
$ga_id = $all_settings['ga_tracking_id'] ?? '';
$contact_email = $all_settings['contact_email'] ?? 'info@gloriolux.ca';
$contact_phone = $all_settings['contact_phone'] ?? '+1 368-599-2247';
$contact_address = $all_settings['contact_address'] ?? 'Calgary, Alberta';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    // Refined Canonical Logic for Clean URLs
    $current_file = basename($_SERVER['PHP_SELF']);
    $canonical_path = "";
    
    if ($current_file === 'index.php') {
        $canonical_path = "";
    } elseif ($current_file === 'blog_post.php' && isset($_GET['slug'])) {
        $canonical_path = "blog/" . $_GET['slug'];
    } else {
        $canonical_path = str_replace('.php', '', $current_file);
    }
    
    // Only keep query parameters that change the page content (drops utm_*, fbclid, error=..., currency switches)
    $canonical_params = [];
    foreach (['id', 'category'] as $param) {
        if (isset($_GET[$param]) && $_GET[$param] !== '') {
            $canonical_params[$param] = (int)$_GET[$param];
        }
    }
    $query_str = !empty($canonical_params) && $current_file !== 'blog_post.php' ? '?' . http_build_query($canonical_params) : '';
    $canonical_url = BASE_URL_FULL . $canonical_path . $query_str;

    // Page overrides: $page_canonical = false prints no canonical; $page_robots sets the robots meta
    $print_canonical = !(isset($page_canonical) && $page_canonical === false);
    if (!isset($page_robots)) {
        $noindex_pages = ['login.php', 'register.php', 'cart.php', 'checkout.php', 'profile.php', 'success.php'];
        $page_robots = in_array($current_file, $noindex_pages, true) ? 'noindex, follow' : 'index, follow';
    }
    ?>
    <?php if ($print_canonical): ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>">
    <?php endif; ?>
    <meta name="robots" content="<?= htmlspecialchars($page_robots) ?>">

    <?php
    // Analytics: GA4 measurement ID from admin settings, falling back to the site's GA4 property.
    $ga_id = preg_match('/^G-[A-Z0-9]{4,20}$/', trim((string)$ga_id)) ? trim($ga_id) : 'G-P6YJS5KVK6';
    // No analytics on cart, checkout, payment-result or account pages.
    $tracking_off_pages = ['cart.php', 'checkout.php', 'success.php', 'login.php', 'register.php', 'profile.php'];
    $load_tracking = !in_array($current_file, $tracking_off_pages, true);
    ?>
    <!-- Google Consent Mode v2: everything denied until the visitor accepts the cookie banner -->
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('consent', 'default', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'denied',
        functionality_storage: 'granted',
        security_storage: 'granted',
        wait_for_update: 500
      });
      gtag('set', 'ads_data_redaction', true);

      // Analytics scripts are only loaded after the visitor accepts (basic consent mode):
      // nothing is sent to Google before that, not even cookieless pings.
      window.glxLoadAnalytics = function () {
        if (window.glxAnalyticsLoaded || !<?= $load_tracking ? 'true' : 'false' ?>) { return; }
        window.glxAnalyticsLoaded = true;
        gtag('consent', 'update', { analytics_storage: 'granted' });

        // Google Analytics 4. Report the page without query strings (except product/category id and
        // campaign tags), so no personal data can leak to Google through URLs.
        var keep = ['id', 'category', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'], params = new URLSearchParams(location.search), clean = new URLSearchParams();
        keep.forEach(function (k) { if (params.has(k)) { clean.set(k, params.get(k)); } });
        var qs = clean.toString();
        gtag('js', new Date());
        gtag('config', '<?= htmlspecialchars($ga_id) ?>', {
          page_location: location.origin + location.pathname + (qs ? '?' + qs : ''),
          allow_google_signals: false,
          allow_ad_personalization_signals: false
        });
        var s = document.createElement('script');
        s.async = true;
        s.src = 'https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($ga_id) ?>';
        document.head.appendChild(s);

        // Google Tag Manager code from admin settings, held in a <template> until consent
        var tpl = document.getElementById('glx-gtm-head');
        if (tpl) {
          Array.prototype.forEach.call(tpl.content.querySelectorAll('script'), function (old) {
            var el = document.createElement('script');
            Array.prototype.forEach.call(old.attributes, function (a) { el.setAttribute(a.name, a.value); });
            el.text = old.text;
            document.head.appendChild(el);
          });
        }
      };
      (function () {
        var choice = null;
        try { choice = localStorage.getItem('glx_consent'); } catch (e) {}
        if (!choice) { var m = document.cookie.match(/(?:^|;\s*)glx_consent=(granted|denied)/); if (m) { choice = m[1]; } }
        if (choice === 'granted') { window.glxLoadAnalytics(); }
      })();
    </script>
    <?php if ($load_tracking && !empty($gtm_h)): ?>
    <template id="glx-gtm-head"><?= $gtm_h ?></template>
    <?php endif; ?>

    <?php
    if (!isset($page_meta_title)) {
        $current_page = basename($_SERVER['PHP_SELF']);
        $seo_stmt = $pdo->prepare("SELECT * FROM seo_meta WHERE page_path = ?");
        $seo_stmt->execute([$current_page]);
        $seo_data = $seo_stmt->fetch();
        
        $page_meta_title = $seo_data ? $seo_data['meta_title'] : 'Gloriolux | Luxury Soy Candles & Gifting';
        $page_meta_desc = $seo_data ? $seo_data['meta_description'] : 'Premium hand-poured luxury soy candles.';
        $page_meta_keywords = $seo_data ? $seo_data['meta_keywords'] : 'candles, luxury, soy wax';
        $page_schema = $seo_data ? $seo_data['schema_code'] : '';
    }
    // Per-view overrides that keep the page's stored schema (e.g. shop category pages)
    if (!empty($page_title_override)) { $page_meta_title = $page_title_override; }
    if (!empty($page_desc_override)) { $page_meta_desc = $page_desc_override; }
    ?>
    <title><?php echo htmlspecialchars($page_meta_title ?? 'Gloriolux'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_meta_desc ?? 'Premium hand-poured luxury soy candles.'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_meta_keywords ?? 'candles, luxury, soy wax'); ?>">
    <?php if(!empty($page_schema)): ?>
        <!-- Structured Data -->
        <?php if(strpos($page_schema, '<script') === false): ?>
<script type="application/ld+json">
<?= $page_schema ?>
</script>
        <?php else: ?>
            <?= $page_schema ?>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Open Graph / Facebook -->
    <?php $og_image = $page_og_image ?? (BASE_URL_FULL . 'assets/img/logo.png'); ?>
    <meta property="og:type" content="<?= htmlspecialchars($page_og_type ?? 'website') ?>">
    <meta property="og:site_name" content="Gloriolux">
    <meta property="og:locale" content="en_CA">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($page_meta_title ?? 'Gloriolux') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_meta_desc ?? 'Premium hand-poured luxury soy candles.') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?= htmlspecialchars($canonical_url) ?>">
    <meta property="twitter:title" content="<?= htmlspecialchars($page_meta_title ?? 'Gloriolux') ?>">
    <meta property="twitter:description" content="<?= htmlspecialchars($page_meta_desc ?? 'Premium hand-poured luxury soy candles.') ?>">
    <meta property="twitter:image" content="<?= htmlspecialchars($og_image) ?>">
    <?php if (!empty($page_extra_schema)): ?>
<script type="application/ld+json">
<?= $page_extra_schema ?>
</script>
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    <!-- Performance Optimization: Preload Critical Assets -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preload" href="<?= BASE_URL ?>assets/img/hero.png" as="image">

    <link rel="icon" href="<?= BASE_URL ?>assets/img/logo.png" type="image/png">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=1.1">
</head>
<body>
    <?php /* The GTM <noscript> iframe is left out on purpose: it would load Google without consent. */ ?>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="<?= BASE_URL ?>" class="brand-logo">
                <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Gloriolux - Luxury Soy Candles Calgary" width="40" height="40" style="width: 40px; height: 40px;">
                <span class="logo-text"><span class="logo-initial">G</span>LORIOLUX</span>
            </a>
            <ul class="nav-links">
                <li><a href="<?= BASE_URL ?>">Home</a></li>
                <li><a href="<?= BASE_URL ?>shop">Shop</a></li>
                <li><a href="<?= BASE_URL ?>blog">Blog</a></li>
                <li><a href="<?= BASE_URL ?>about">Our Story</a></li>
                <li><a href="<?= BASE_URL ?>contact">Support</a></li>
            </ul>
            <div class="nav-icons">
                <div class="currency-switcher" style="margin-right: 15px; font-size: 0.8rem; font-weight: bold; color: var(--primary-color);">
                    <a href="<?= BASE_URL ?>change_currency.php?currency=CAD" style="color: <?= $_SESSION['currency'] === 'CAD' ? 'var(--secondary-color)' : 'inherit' ?>; text-decoration: none;">CAD</a> | 
                    <a href="<?= BASE_URL ?>change_currency.php?currency=USD" style="color: <?= $_SESSION['currency'] === 'USD' ? 'var(--secondary-color)' : 'inherit' ?>; text-decoration: none;">USD</a>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="<?= BASE_URL ?>profile.php" title="Profile"><i class="fas fa-user"></i></a>
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <a href="<?= BASE_URL ?>admin/index.php" title="Admin Dashboard"><i class="fas fa-cog"></i></a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>login.php" title="Login"><i class="fas fa-user"></i></a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>cart.php" class="cart-icon" title="Cart">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-count">
                        <?php 
                        if(isset($_SESSION['user_id'])) {
                            $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
                            $stmt->execute([$_SESSION['user_id']]);
                            echo $stmt->fetchColumn() ?: '0';
                        } else {
                            echo '0';
                        }
                        ?>
                    </span>
                </a>
            </div>
            <div class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>
    
    <main class="main-content">
