<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

$rootReal = realpath(ROOT_PATH) ?: ROOT_PATH;
$rootReal = str_replace('\\', '/', $rootReal);
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
$docRoot = $docRoot ? str_replace('\\', '/', $docRoot) : false;

if (!defined('BASE_URL')) {
    if ($docRoot && strpos($rootReal, $docRoot) === 0) {
        $basePath = substr($rootReal, strlen($docRoot));
        $basePath = str_replace('\\', '/', $basePath);
        if ($basePath === '' || $basePath === '/') {
            define('BASE_URL', '/');
        } else {
            define('BASE_URL', rtrim($basePath, '/') . '/');
        }
    } else {
        define('BASE_URL', './');
    }
}

require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/functions.php';
