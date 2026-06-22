<?php
/**
 * SimpleGallery — outputs an image gallery from a folder.
 *
 * Usage:
 *   [[SimpleGallery? &dir=`assets/images/galleries/podiyi` &tw=`200` &th=`150`]]
 *
 * Params:
 *   &dir  - folder with images (relative to site root). Required.
 *   &tw   - thumbnail width  (default 200)
 *   &th   - thumbnail height (default 150)
 *   &tpl       - chunk name or @CODE for one item. Placeholders: [+thumb+] [+full+] [+name+]
 *   &outerTpl  - chunk name or @CODE wrapper. Placeholder: [+wrapper+]
 *   &limit - max images (0 = all)
 */

$dir   = isset($dir) ? trim($dir, '/') : '';
$tw    = isset($tw) ? (int) $tw : 200;
$th    = isset($th) ? (int) $th : 150;
$limit = isset($limit) ? (int) $limit : 0;

if ($dir === '') {
    return '<em>SimpleGallery: не вказано параметр &dir</em>';
}

$base = MODX_BASE_PATH;
$path = $base . $dir;
if (!is_dir($path)) {
    return '<em>SimpleGallery: папку не знайдено — ' . htmlspecialchars($dir) . '</em>';
}

$files = [];
foreach (scandir($path) as $f) {
    if ($f === '.' || $f === '..') {
        continue;
    }
    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
        $files[] = $f;
    }
}
sort($files);
if ($limit > 0) {
    $files = array_slice($files, 0, $limit);
}
if (empty($files)) {
    return '<em>SimpleGallery: у папці немає зображень</em>';
}

// Resolve a template param (chunk name or @CODE:) to a raw template string.
$resolveTpl = static function ($modx, $tpl, $default) {
    if ($tpl === null || $tpl === '') {
        return $default;
    }
    if (strpos($tpl, '@CODE:') === 0) {
        return substr($tpl, 6);
    }
    $chunk = $modx->getChunk($tpl);
    return ($chunk === false || $chunk === null || $chunk === '') ? $default : $chunk;
};

$itemTpl = $resolveTpl(
    $modx,
    isset($tpl) ? $tpl : '',
    '<a href="[+full+]" class="sg-item" title="[+name+]" target="_blank"><img src="[+thumb+]" alt="[+name+]" class="img-thumbnail" style="width:' . $tw . 'px;height:' . $th . 'px;object-fit:cover;"></a>'
);
$wrapTpl = $resolveTpl(
    $modx,
    isset($outerTpl) ? $outerTpl : '',
    '<div class="sg-gallery d-flex flex-wrap gap-2 mb-4">[+wrapper+]</div>'
);

$rows = '';
foreach ($files as $f) {
    $rel   = $dir . '/' . $f;
    $thumb = $modx->runSnippet('phpthumb', [
        'input'   => $rel,
        'options' => 'w=' . $tw . ',h=' . $th . ',zc=C',
    ]);
    $rows .= $modx->parseText($itemTpl, [
        'thumb' => $thumb,
        'full'  => '/' . $rel,
        'name'  => pathinfo($f, PATHINFO_FILENAME),
    ]);
}

return $modx->parseText($wrapTpl, ['wrapper' => $rows]);
