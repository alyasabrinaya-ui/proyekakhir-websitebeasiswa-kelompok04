<?php
require_once __DIR__ . '/../includes/init.php';
requireUser();
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(url('beasiswa/daftar.php')); }
    verifyCsrf();
    $pdo = db();
    $user = currentUser($pdo);
    if (!$user) { throw new RuntimeException('Sesi user tidak valid. Silakan login ulang.'); }

    $beasiswaId = (int) ($_POST['beasiswa_id'] ?? 0);
    $stmt = $pdo->prepare('SELECT * FROM beasiswa WHERE id=? AND status="aktif" LIMIT 1');
    $stmt->execute([$beasiswaId]);
    $beasiswa = $stmt->fetch();
    if (!$beasiswa) { throw new RuntimeException('Beasiswa tidak valid atau tidak aktif.'); }
    if (!isRegistrationOpen($beasiswa['tanggal_mulai'] ?? null, (string) $beasiswa['deadline'])) {
        throw new RuntimeException('Pendaftaran beasiswa ini belum dibuka atau sudah ditutup.');
    }

    // Cek apakah user sudah pernah daftar beasiswa ini
    $cekPendaftar = $pdo->prepare('
        SELECT id 
        FROM pendaftar 
        WHERE user_id = ? 
        AND beasiswa_id = ?
        LIMIT 1
    ');

    $cekPendaftar->execute([
        (int) $user['id'],
        $beasiswaId
    ]);

    if ($cekPendaftar->fetch()) {
        throw new RuntimeException('Kamu sudah terdaftar pada beasiswa ini.');
    }



    $nama = trim((string) ($_POST['nama_lengkap'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $noHp = trim((string) ($_POST['no_hp'] ?? ''));
    $asal = trim((string) ($_POST['asal_sekolah'] ?? ''));
    $tanggalLahir = trim((string) ($_POST['tanggal_lahir'] ?? ''));
    $jurusan = trim((string) ($_POST['jurusan'] ?? ''));
    $nilai = (float) ($_POST['nilai_rata'] ?? -1);
    $penghasilan = (float) ($_POST['penghasilan_ortu'] ?? -1);

    if ($nama === '' || $email === '' || $noHp === '' || $asal === '' || $tanggalLahir === '' || $jurusan === '') {
        throw new RuntimeException('Lengkapi semua data diri sebelum mengirim pendaftaran.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { throw new RuntimeException('Format email tidak valid.'); }
    if (!validDate($tanggalLahir)) { throw new RuntimeException('Tanggal lahir tidak valid.'); }
    if ($nilai < 0 || $nilai > 100) { throw new RuntimeException('Nilai/IPK konversi harus 0 sampai 100.'); }
    if ($penghasilan < 0) { throw new RuntimeException('Penghasilan orang tua tidak valid.'); }

    $fileBag = $_FILES['berkas_upload'] ?? null;
    if (!$fileBag || !is_array($fileBag) || !isset($fileBag['name']) || !is_array($fileBag['name'])) {
        throw new RuntimeException('Upload minimal satu berkas pendaftaran.');
    }

    $uploaded = [];
    $totalFiles = count($fileBag['name']);
    for ($index = 0; $index < $totalFiles; $index++) {
        $file = uploadedFileAt($fileBag, (int) $index);
        if (!$file || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $path = handleUpload($file, 'berkas_' . $beasiswaId . '_' . ($index + 1));
        if (!$path) {
            continue;
        }
        $originalName = trim((string) ($file['name'] ?? ''));
        $uploaded[] = [
            'nama_persyaratan' => $originalName !== '' ? $originalName : 'Berkas ' . (count($uploaded) + 1),
            'file_path' => $path,
            'original_name' => $originalName,
        ];
    }

    if (!$uploaded) {
        throw new RuntimeException('Upload minimal satu berkas pendaftaran.');
    }

    $kode = generateRegistrationCode($pdo);
    $firstPath = $uploaded[0]['file_path'] ?? null;
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO pendaftar (kode_pendaftaran, user_id, beasiswa_id, nama_lengkap, email, no_hp, asal_sekolah, tanggal_lahir, jurusan, nilai_rata, penghasilan_ortu, berkas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$kode, (int) $user['id'], $beasiswaId, $nama, $email, $noHp, $asal, $tanggalLahir, $jurusan, $nilai, $penghasilan, $firstPath]);
    $pendaftarId = (int) $pdo->lastInsertId();
    $docStmt = $pdo->prepare('INSERT INTO pendaftar_berkas (pendaftar_id, nama_persyaratan, file_path, original_name) VALUES (?, ?, ?, ?)');
    foreach ($uploaded as $doc) {
        $docStmt->execute([$pendaftarId, $doc['nama_persyaratan'], $doc['file_path'], $doc['original_name']]);
    }
    $profileStmt = $pdo->prepare('UPDATE users SET nama_lengkap=?, email=?, no_hp=?, asal_perguruan=?, jurusan=?, jalur_beasiswa=? WHERE id=?');
    $profileStmt->execute([$nama, $email, $noHp, $asal, $jurusan, $beasiswa['kategori'], (int) $user['id']]);
    $pdo->commit();

    $_SESSION['user_name'] = $nama;
    flash('success', 'Pendaftaran berhasil. Simpan kode pendaftaranmu.');
    redirect(url('status/cek_status.php?kode=' . urlencode($kode) . '&success=1'));
} catch (Throwable $error) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', $error->getMessage());
    redirect(backUrl(url('beasiswa/daftar.php')));
}
