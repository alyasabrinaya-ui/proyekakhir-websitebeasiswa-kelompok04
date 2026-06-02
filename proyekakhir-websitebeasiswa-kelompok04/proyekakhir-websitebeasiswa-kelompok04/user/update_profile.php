<?php
require_once __DIR__ . '/../includes/init.php';
requireUser();
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(url('user/profile.php')); }
    verifyCsrf();
    $pdo = db();
    $user = currentUser($pdo);
    $nama = trim((string) ($_POST['nama_lengkap'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $noHp = trim((string) ($_POST['no_hp'] ?? ''));
    $kategori = trim((string) ($_POST['jalur_beasiswa'] ?? 'Akademik'));
    if ($nama === '' || $email === '' || $noHp === '') {
        throw new RuntimeException('Nama, email, dan nomor HP wajib diisi.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Format email tidak valid.');
    }
    if (!in_array($kategori, allowedKategori(), true)) {
        throw new RuntimeException('Kategori pilihan tidak valid.');
    }
    $stmt = $pdo->prepare('UPDATE users SET nama_lengkap=?, email=?, no_hp=?, status_user=?, jalur_beasiswa=?, asal_perguruan=?, jurusan=?, tanggal_lahir=? WHERE id=?');
    $tanggalLahir = trim((string) ($_POST['tanggal_lahir'] ?? ''));
    $stmt->execute([
        $nama, $email, $noHp,
        'Mahasiswa', $kategori,
        trim((string) ($_POST['asal_perguruan'] ?? '')),
        trim((string) ($_POST['jurusan'] ?? '')),
        $tanggalLahir !== '' ? $tanggalLahir : null,
        (int) $user['id'],
    ]);
    $_SESSION['user_name'] = $nama;
    flash('success', 'Profil berhasil diperbarui.');
} catch (Throwable $error) {
    flash('error', $error->getMessage());
}
redirect(url('user/profile.php'));
