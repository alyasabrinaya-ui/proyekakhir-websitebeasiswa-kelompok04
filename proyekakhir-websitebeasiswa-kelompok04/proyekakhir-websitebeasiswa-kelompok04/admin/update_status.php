<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(url('admin/data_pendaftar.php')); }
    verifyCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $status = (string) ($_POST['status'] ?? '');
    $catatan = trim((string) ($_POST['catatan_admin'] ?? ''));
    $tanggalPengumuman = trim((string) ($_POST['tanggal_pengumuman'] ?? ''));

    if ($id <= 0 || !in_array($status, allowedStatuses(), true)) {
        throw new RuntimeException('Data status tidak valid.');
    }

    $pdo = db();

    // Jika status adalah Lulus / Tidak Lulus dan tanggal pengumuman belum diisi, set ke hari ini
    $needsAnnouncement = in_array($status, ['Lulus', 'Tidak Lulus', 'Menunggu Daftar Ulang', 'Sudah Daftar Ulang', 'Tidak Daftar Ulang'], true);
    if ($needsAnnouncement && $tanggalPengumuman === '') {
        // Ambil tanggal_pengumuman yang sudah ada, jika belum ada baru set hari ini
        $existing = $pdo->prepare('SELECT tanggal_pengumuman FROM pendaftar WHERE id = ? LIMIT 1');
        $existing->execute([$id]);
        $row = $existing->fetch();
        $existingDate = $row['tanggal_pengumuman'] ?? null;
        if (!$existingDate) {
            $tanggalPengumuman = date('Y-m-d');
        } else {
            $tanggalPengumuman = $existingDate;
        }
    }

    if ($tanggalPengumuman !== '' && !validDate($tanggalPengumuman)) {
        throw new RuntimeException('Format tanggal pengumuman tidak valid.');
    }

    $stmt = $pdo->prepare('UPDATE pendaftar SET status=?, catatan_admin=?, tanggal_pengumuman=? WHERE id=?');
    $stmt->execute([
        $status,
        $catatan,
        $tanggalPengumuman !== '' ? $tanggalPengumuman : null,
        $id
    ]);
    flash('success', 'Status pendaftar berhasil diperbarui.');
} catch (Throwable $error) {
    flash('error', $error->getMessage());
}
redirect(url('admin/data_pendaftar.php'));
