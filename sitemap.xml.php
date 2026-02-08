<?php
/**
 * XML Sitemap for SEO
 * Jaiwin Offset - Digital Print Services
 */

header('Content-Type: application/xml; charset=UTF-8');

$baseUrl = 'http://localhost/printserv'; // Update this for production
$lastModified = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// Define pages
$pages = [
    [
        'url' => '/',
        'priority' => '1.0',
        'changefreq' => 'weekly'
    ],
    [
        'url' => '/about.php',
        'priority' => '0.8',
        'changefreq' => 'monthly'
    ],
    [
        'url' => '/contact.php',
        'priority' => '0.9',
        'changefreq' => 'monthly'
    ]
];

// Generate sitemap entries
foreach ($pages as $page) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($baseUrl . $page['url']) . "</loc>\n";
    echo "    <lastmod>" . $lastModified . "</lastmod>\n";
    echo "    <changefreq>" . $page['changefreq'] . "</changefreq>\n";
    echo "    <priority>" . $page['priority'] . "</priority>\n";
    echo "  </url>\n";
}

echo '</urlset>';
?>
