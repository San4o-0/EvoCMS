<?php
/**
 * NewsImage — outputs the current document's "img" TV as an <img> tag.
 * Returns '' when the TV is empty (so non-news pages show nothing).
 *
 * Usage in a template: [[NewsImage]]
 */

$id = $modx->documentIdentifier;
if (empty($id)) {
    return '';
}

$tv  = $modx->getTemplateVarOutput(['img'], $id);
$img = isset($tv['img']) ? trim($tv['img']) : '';

if ($img === '') {
    return '';
}

$title = '';
if (isset($modx->documentObject['pagetitle'])) {
    $pt = $modx->documentObject['pagetitle'];
    $title = is_array($pt) ? ($pt[1] ?? '') : $pt;
}

return '<img src="/' . ltrim($img, '/') . '" class="img-fluid mb-4 rounded" alt="' . htmlspecialchars($title, ENT_QUOTES) . '">';
