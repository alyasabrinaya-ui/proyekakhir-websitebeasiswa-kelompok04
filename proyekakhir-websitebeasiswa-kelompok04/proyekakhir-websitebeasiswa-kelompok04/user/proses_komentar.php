<?php
require_once __DIR__ . '/../includes/init.php';
requireUser();
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(url('user/komentar.php')); }
    verifyCsrf();
    $pdo = db();
    $user = currentUser($pdo);
    $beasiswaId = (int) ($_POST['beasiswa_id'] ?? 0);
    $isi = trim((string) ($_POST['isi_komentar'] ?? ''));
    if ($beasiswaId <= 0 || $isi === '') {
        throw new RuntimeException('Beasiswa dan komentar wajib diisi.');
    }
    $stmt = $pdo->prepare('INSERT INTO komentar (user_id, beasiswa_id, nama, email, isi_komentar) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([(int) $user['id'], $beasiswaId, $user['nama_lengkap'], $user['email'], $isi]);
    flash('success', 'Komentar berhasil dikirim.');
} catch (Throwable $error) {
    flash('error', $error->getMessage());
}
redirect(url('user/komentar.php'));
