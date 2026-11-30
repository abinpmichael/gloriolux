<?php
header("Content-Type: application/xml; charset=utf-8");
require_once 'includes/db.php';

// Define the base URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$base_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . str_replace('sitemap.php', '', $_SERVER['PHP_SELF']);

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

// Static Pages
$static_pages = [
    '' => '1.0',
    'shop' => '0.9',
    'blog' => '0.8',
    'about' => '0.8',
    'contact' => '0.7',
    'faq' => '0.6',
    'shipping' => '0.5',
    'privacy' => '0.3'
];

foreach ($static_pages as $page => $priority) {
    echo '<url>';
    echo '<loc>' . $base_url . $page . '</loc>';
    echo '<changefreq>weekly</changefreq>';
    echo '<priority>' . $priority . '</priority>';
    echo '</url>';
}

// Shop category pages (only categories that have visible products)
try {
    $stmt = $pdo->query("SELECT DISTINCT c.id FROM categories c JOIN products p ON p.category_id = c.id WHERE p.is_hidden = 0");
    while ($row = $stmt->fetch()) {
        echo '<url>';
        echo '<loc>' . $base_url . 'shop?category=' . (int)$row['id'] . '</loc>';
        echo '<changefreq>weekly</changefreq>';
        echo '<priority>0.8</priority>';
        echo '</url>';
    }
} catch (PDOException $e) {
    // Skip categories if the query fails
}

// Products
try {
    $stmt = $pdo->query("SELECT id, created_at FROM products WHERE is_hidden = 0");
    while ($row = $stmt->fetch()) {
        echo '<url>';
        echo '<loc>' . $base_url . 'product?id=' . (int)$row['id'] . '</loc>';
        echo '<lastmod>' . date('Y-m-d', strtotime($row['created_at'])) . '</lastmod>';
        echo '<changefreq>monthly</changefreq>';
        echo '<priority>0.8</priority>';
        echo '</url>';
    }
} catch (PDOException $e) {
    // Handle error or skip
}

// Blogs
try {
    $stmt = $pdo->query("SELECT slug, updated_at FROM blogs");
    while ($row = $stmt->fetch()) {
        echo '<url>';
        echo '<loc>' . $base_url . 'blog/' . htmlspecialchars($row['slug'], ENT_XML1) . '</loc>';
        echo '<lastmod>' . date('Y-m-d', strtotime($row['updated_at'])) . '</lastmod>';
        echo '<changefreq>monthly</changefreq>';
        echo '<priority>0.7</priority>';
        echo '</url>';
    }
} catch (PDOException $e) {
    // Handle error or skip
}

echo '</urlset>';
?>
