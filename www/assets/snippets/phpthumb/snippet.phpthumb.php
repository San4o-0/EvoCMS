<?php
/**
 * phpthumb snippet for Evolution CMS 3
 *
 * Usage:
 *   [[phpthumb? &input=`assets/images/foo.jpg` &options=`w=200,h=200,zc=C`]]
 *
 * Generates (and caches) a resized thumbnail using the james-heinrich/phpThumb
 * library via the Helpers\PHPThumb wrapper, and returns the URL to the thumb.
 * On any failure it falls back to the original image path.
 */

$input   = isset($input)   ? trim($input)   : '';
$options = isset($options) ? trim($options) : '';

if ($input === '') {
    return '';
}

$base    = defined('MODX_BASE_PATH') ? MODX_BASE_PATH : rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/';
$src     = ltrim($input, '/');
$srcFull = $base . $src;

// Source missing -> just return the original path
if (!is_file($srcFull)) {
    return $input;
}

$cacheRelDir = 'assets/thumbs/';
$cacheDir    = $base . $cacheRelDir;
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0775, true);
}

$ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
if ($ext === 'jpeg') {
    $ext = 'jpg';
}

// Cache key depends on source path, options and source mtime
$hash    = md5($src . '|' . $options . '|' . @filemtime($srcFull));
$outRel  = $cacheRelDir . $hash . '.' . $ext;
$outFull = $base . $outRel;

if (!is_file($outFull)) {
    try {
        if (!class_exists('\Helpers\PHPThumb')) {
            require_once $base . 'assets/lib/Helpers/PHPThumb.php';
        }
        $thumb = new \Helpers\PHPThumb();
        if (!$thumb->create($srcFull, $outFull, $options)) {
            return $input; // generation failed -> original
        }
    } catch (\Throwable $e) {
        return $input;
    }
}

return '/' . $outRel;
