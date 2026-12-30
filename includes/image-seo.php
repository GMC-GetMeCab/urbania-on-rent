<?php
/*
 * Image SEO helpers (Google Images / Lens):
 *  - urb_photo_credit(): the Wikimedia Commons credit of a destination photo (includes/image-credits.json,
 *    matched by destination, the same photo is used from every origin city).
 *  - urb_image_object(): schema.org ImageObject with caption, place, author and licence.
 * Used by route.php (page schema) and generate_image_sitemap.php (sitemap-images.xml).
 */

require_once __DIR__ . '/services/ImageAltService.php';

if (!defined('URB_SITE')) define('URB_SITE', 'https://urbaniaonrentdelhi.co.in');

function urb_photo_credit($destSlugOrName) {
    static $byDest = null;
    if ($byDest === null) {
        $byDest = [];
        $list = json_decode((string) @file_get_contents(__DIR__ . '/image-credits.json'), true) ?: [];
        foreach ($list as $c) {
            foreach ((array) ($c['used_on'] ?? []) as $u) {
                $core = preg_replace('/^(delhi|gurgaon|noida|ghaziabad|faridabad)-to-/', '', (string) ($u['url'] ?? ''));
                $core = preg_replace('/-urbania-on-rent$/', '', $core);
                if ($core !== '' && !isset($byDest[$core])) $byDest[$core] = $c;
            }
        }
    }
    $key = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', (string) $destSlugOrName), '-'));
    return $byDest[$key] ?? null;
}

// Core destination slug of a route record: 'delhi-to-alwar-urbania-on-rent' -> 'alwar'
function urb_dest_core($dest) {
    $slug = (string) ($dest['slug'] ?? '');
    $core = preg_replace('/^(delhi|gurgaon|noida|ghaziabad|faridabad)-to-/', '', $slug);
    $core = preg_replace('/-urbania-on-rent$/', '', $core);
    return $core !== '' ? $core : (string) ($dest['destination'] ?? '');
}

function urb_image_object($path, $caption, $place = '', $credit = null) {
    $url = URB_SITE . '/' . ltrim((string) $path, '/');
    $o = ['@type' => 'ImageObject', 'contentUrl' => $url, 'url' => $url, 'caption' => $caption, 'name' => $caption];
    if ($place !== '') $o['contentLocation'] = ['@type' => 'Place', 'name' => $place];
    if ($credit) {
        if (!empty($credit['artist'])) $o['creator'] = ['@type' => 'Person', 'name' => strip_tags($credit['artist'])];
        $o['creditText'] = 'Photo: ' . strip_tags($credit['artist'] ?? 'Wikimedia Commons') . ', ' . ($credit['license'] ?? '') . ', via Wikimedia Commons';
        if (!empty($credit['license_url'])) $o['license'] = $credit['license_url'];
        if (!empty($credit['page'])) $o['acquireLicensePage'] = $credit['page'];
    }
    $file = dirname(__DIR__) . '/' . ltrim((string) $path, '/');
    $size = is_file($file) ? @getimagesize($file) : false;
    if ($size) { $o['width'] = $size[0]; $o['height'] = $size[1]; }
    return $o;
}

// The destination photo of a route page + our Force Urbania, as ImageObjects
function urb_route_images($dest, $origin) {
    $place = trim(($dest['destination'] ?? '') . (!empty($dest['state']) ? ', ' . $dest['state'] : ''));
    $alt = ImageAltService::getDestinationAlt($dest['hero_image'] ?? '', $dest['destination'] ?? '', $origin, $dest['state'] ?? '');
    $credit = urb_photo_credit(urb_dest_core($dest));
    $out = [];
    if (!empty($dest['hero_image'])) $out[] = urb_image_object($dest['hero_image'], $alt, $credit ? $place : '', $credit);
    $out[] = urb_image_object('images/urbania-rent.webp', 'Force Urbania on rent for ' . $origin . ' to ' . ($dest['destination'] ?? '') . ' trips');
    return $out;
}
