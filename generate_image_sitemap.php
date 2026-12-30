<?php
/*
 * Builds sitemap-images.xml (Google Images / Lens) from the pages in sitemap.xml.
 *   php generate_image_sitemap.php
 * Route pages: their destination photo + our Force Urbania photo (same as the page schema in route.php).
 * Other pages: the local photos their PHP file shows (logos and icons left out).
 * Run it again after adding pages or photos. Command line only.
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

require __DIR__ . '/includes/site-data.php';
require __DIR__ . '/includes/destinations-data.php';
require __DIR__ . '/includes/image-seo.php';

$xml = (string) @file_get_contents(__DIR__ . '/sitemap.xml');
preg_match_all('#<loc>([^<]+)</loc>#', $xml, $m);
$urls = array_values(array_unique($m[1]));

$skip = '#(logo|icon|favicon|apple-touch|placeholder|whatsapp)#i';
$out = [];
$pages = 0;
$images = 0;
foreach ($urls as $url) {
    $path = (string) parse_url($url, PHP_URL_PATH);
    $file = $path === '/' || $path === '' ? 'index.php' : ltrim($path, '/');
    $locs = [];
    $dest = preg_match('#-to-.+-urbania-on-rent\.php$#', $file) ? get_destination_by_slug(basename($file, '.php')) : null;
    if ($dest) {
        foreach (urb_route_images($dest, $dest['origin'] ?: 'Delhi') as $im) $locs[] = $im['contentUrl'];
    } elseif (is_file(__DIR__ . '/' . $file)) {
        $src = (string) file_get_contents(__DIR__ . '/' . $file);
        // blog-*.php: the cover photo comes from $blogs in includes/site-data.php
        if (preg_match('#\$post_slug\s*=\s*[\'"]([^\'"]+)#', $src, $ps) && !empty($blogs[$ps[1]]['img'])) {
            $locs[] = URB_SITE . '/' . ltrim($blogs[$ps[1]]['img'], '/');
        }
        preg_match_all('#images/[A-Za-z0-9_./-]+\.(?:webp|jpe?g|png|avif)#', $src, $im);
        foreach (array_unique($im[0]) as $p) {
            if (preg_match($skip, $p) || !is_file(__DIR__ . '/' . $p)) continue;
            $locs[] = URB_SITE . '/' . $p;
        }
    }
    $locs = array_slice(array_values(array_unique($locs)), 0, 20);
    if (!$locs) continue;
    $pages++;
    $images += count($locs);
    $out[] = '  <url><loc>' . htmlspecialchars($url, ENT_XML1) . '</loc>' . implode('', array_map(function ($l) {
        return '<image:image><image:loc>' . htmlspecialchars($l, ENT_XML1) . '</image:loc></image:image>';
    }, $locs)) . '</url>';
}

$body = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
    . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n"
    . implode("\n", $out) . "\n</urlset>\n";
file_put_contents(__DIR__ . '/sitemap-images.xml', $body);
echo "sitemap-images.xml: $pages pages, $images images, " . round(strlen($body) / 1048576, 2) . " MB\n";
