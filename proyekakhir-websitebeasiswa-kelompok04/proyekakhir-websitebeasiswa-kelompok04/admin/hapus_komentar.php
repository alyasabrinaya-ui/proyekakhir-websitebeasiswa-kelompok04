<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(url('admin/komentar_user.php')); }
    verifyCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) { throw new RuntimeException('ID komentar tidak valid.'); }
    $stmt = db()->prepare('DELETE FROM komentar WHERE id=?');
    $stmt->execute([$id]);
    flash('success', 'Komentar berhasil dihapus.');
} catch (Throwable $error) { flash('error', $error->getMessage()); }
redirect(url('admin/komentar_user.php'));
