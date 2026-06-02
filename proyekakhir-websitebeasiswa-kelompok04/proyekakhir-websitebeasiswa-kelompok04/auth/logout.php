<?php
require_once __DIR__ . '/../includes/init.php';

// Hapus semua data session
$_SESSION = [];

// Hapus session cookie di browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Hancurkan session sepenuhnya
session_destroy();

// Mulai session baru yang bersih untuk flash message
session_start();
$_SESSION['flash'] = ['type' => 'success', 'message' => 'Berhasil logout. Sampai jumpa!'];

// Redirect ke halaman utama
$baseUrl = defined('BASE_URL') ? BASE_URL : './';
header('Location: ' . $baseUrl . 'index.php');
exit;
