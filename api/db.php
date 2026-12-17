<?php
// PHP runtime on Vercel: https://github.com/vercel-community/php
// DATABASE_URL is a Neon PostgreSQL URL, configured in Vercel Project Settings.
function db(): ?PDO {
    static $pdo = null;
    static $attempted = false;
    if ($attempted) return $pdo;
    $attempted = true;
    $url = getenv('DATABASE_URL');
    if (!$url) return null;
    $parts = parse_url($url);
    if (!$parts || empty($parts['host'])) return null;
    $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s;sslmode=require', $parts['host'], $parts['port'] ?? 5432, ltrim($parts['path'] ?? '/neondb', '/'));
    try {
        $pdo = new PDO($dsn, rawurldecode($parts['user'] ?? ''), rawurldecode($parts['pass'] ?? ''), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_TIMEOUT => 3]);
    } catch (Throwable $e) { error_log('Neon connection failed: ' . $e->getMessage()); }
    return $pdo;
}
