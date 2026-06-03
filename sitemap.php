<?php
/**
 * Jane Makeup & Hair - Dynamic XML Sitemap Generator
 * Reads services and cities from config.php, checks for their physical existence,
 * and outputs a standard XML sitemap for search engines.
 */

header("Content-Type: application/xml; charset=utf-8");

// Set allowed flag for config.php
define('allowed', true);
require_once __DIR__ . '/includes/config.php';

// Canonical base URL from config.php or fallback
$baseUrl = defined('SITE_URL') ? SITE_URL : 'https://janemakeuphair.com';

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Core Pages -->
    <url>
        <loc><?php echo $baseUrl; ?>/</loc>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc><?php echo $baseUrl; ?>/about</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc><?php echo $baseUrl; ?>/gallery</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc><?php echo $baseUrl; ?>/contact</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>

    <!-- Dynamic Service Pages -->
    <?php if (isset($services) && is_array($services)): ?>
        <?php foreach ($services as $service): 
            $filePath = __DIR__ . '/services/' . $service['slug'] . '.php';
            if (file_exists($filePath)): ?>
    <url>
        <loc><?php echo $baseUrl; ?>/services/<?php echo htmlspecialchars($service['slug']); ?></loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Dynamic Service Area Pages -->
    <?php if (isset($areas) && is_array($areas)): ?>
        <?php foreach ($areas as $area): 
            $filePath = __DIR__ . '/area-served/' . $area['slug'] . '.php';
            if (file_exists($filePath)): ?>
    <url>
        <loc><?php echo $baseUrl; ?>/area-served/<?php echo htmlspecialchars($area['slug']); ?></loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</urlset>
