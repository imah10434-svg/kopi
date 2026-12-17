<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
if ($path === '/api/menu' || $path === '/api/menu.php') {
    require dirname(__DIR__) . '/api/menu.php';
    return true;
}
$asset = __DIR__ . $path;
if ($path !== '/' && is_file($asset)) return false;
require __DIR__ . '/index.php';
