<?php
header('Content-Type: application/xml; charset=utf-8');
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$dir  = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
echo '  <url><loc>https://' . htmlspecialchars($host . $dir, ENT_QUOTES, 'UTF-8') . '/</loc><changefreq>daily</changefreq><priority>1.0</priority></url>' . "\n";
echo '</urlset>' . "\n";