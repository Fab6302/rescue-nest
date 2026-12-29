<?php
// Local PHP server. Only real files inside public/ may bypass the Laravel router.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$root = realpath(__DIR__.'/public').DIRECTORY_SEPARATOR;
$file = str_contains($path, "\0") ? false : realpath($root.ltrim($path, '/'));
if ($file && str_starts_with($file, $root) && is_file($file) && !str_ends_with($file,'.php')) {
    return false;
}
require __DIR__.'/public/index.php';
