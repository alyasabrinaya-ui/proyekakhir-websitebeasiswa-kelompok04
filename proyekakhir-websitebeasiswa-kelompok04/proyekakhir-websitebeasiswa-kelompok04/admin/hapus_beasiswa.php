<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(url('admin/data_beasiswa.php')); }
    verifyCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) { throw new RuntimeException('ID beasiswa tidak valid.'); }
    $pdo = db();
    $paths = [];
    $stmt = $pdo->prepare('SELECT berkas FROM pendaftar WHERE beasiswa_id=? AND berkas IS NOT NULL');
    $stmt->execute([$id]);
    foreach ($stmt->fetchAll() as $row) { $paths[] = $row['berkas']; }
    $stmt = $pdo->prepare('SELECT pb.file_path FROM pendaftar_berkas pb JOIN pendaftar p ON p.id=pb.pendaftar_id WHERE p.beasiswa_id=?');
    $stmt->execute([$id]);
    foreach ($stmt->fetchAll() as $row) { $paths[] = $row['file_path']; }
    $stmt = $pdo->prepare('DELETE FROM beasiswa WHERE id=?');
    $stmt->execute([$id]);
    foreach (array_unique(array_filter($paths)) as $path) {
        $file = ROOT_PATH . '/' . $path;
        if (is_file($file)) { @unlink($file); }
    }
    flash('success', 'Beasiswa berhasil dihapus.');
} catch (Throwable $error) { flash('error', $error->getMessage()); }
redirect(url('admin/data_beasiswa.php'));
