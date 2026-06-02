<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(url('admin/data_pendaftar.php')); }
    verifyCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) { throw new RuntimeException('ID pendaftar tidak valid.'); }
    $pdo = db();
    $paths = [];
    $stmt = $pdo->prepare('SELECT berkas FROM pendaftar WHERE id=?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && !empty($row['berkas'])) { $paths[] = $row['berkas']; }
    $stmt = $pdo->prepare('SELECT file_path FROM pendaftar_berkas WHERE pendaftar_id=?');
    $stmt->execute([$id]);
    foreach ($stmt->fetchAll() as $doc) { $paths[] = $doc['file_path']; }
    $stmt = $pdo->prepare('DELETE FROM pendaftar WHERE id=?');
    $stmt->execute([$id]);
    foreach (array_unique(array_filter($paths)) as $path) {
        $file = ROOT_PATH . '/' . $path;
        if (is_file($file)) { @unlink($file); }
    }
    flash('success', 'Pendaftar berhasil dihapus.');
} catch (Throwable $error) { flash('error', $error->getMessage()); }
redirect(url('admin/data_pendaftar.php'));
