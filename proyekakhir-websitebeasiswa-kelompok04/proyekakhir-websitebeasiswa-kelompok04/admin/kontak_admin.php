<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
$pdo = requireDatabase('Kontak Admin', 'kontak');
$pageTitle = 'Kontak Admin'; $active = 'kontak'; $layout = 'admin';

$kontak = getKontakAdmin($pdo);
$error = null; $success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $no_wa = trim((string) ($_POST['no_wa'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $jam = trim((string) ($_POST['jam_layanan'] ?? ''));
        if ($nama === '' || $no_wa === '' || $email === '' || $jam === '') {
            throw new RuntimeException('Semua field wajib diisi.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Format email tidak valid.');
        }
        if ($kontak) {
            $stmt = $pdo->prepare('UPDATE kontak_admin SET nama=?, no_wa=?, email=?, jam_layanan=? WHERE id=?');
            $stmt->execute([$nama, $no_wa, $email, $jam, $kontak['id']]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO kontak_admin (nama, no_wa, email, jam_layanan) VALUES (?,?,?,?)');
            $stmt->execute([$nama, $no_wa, $email, $jam]);
        }
        flash('success', 'Data kontak admin berhasil disimpan.');
        redirect(url('admin/kontak_admin.php'));
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
    $kontak = getKontakAdmin($pdo);
}

require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-[96rem] flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/admin_sidebar.php'; ?>
    <div class="min-w-0 flex-1">
        <div class="rounded-[2.5rem] bg-white/80 p-6 shadow-2xl shadow-slate-200 ring-1 ring-white backdrop-blur sm:p-8">
            <h1 class="text-3xl font-black text-slate-950">Kontak Admin</h1>
            <p class="mt-2 text-slate-500">Informasi kontak yang ditampilkan kepada user yang lulus untuk keperluan daftar ulang offline.</p>
            <?php if ($error): ?><div class="mt-4 rounded-2xl bg-rose-50 p-4 text-rose-800 font-bold ring-1 ring-rose-200"><?php echo e($error); ?></div><?php endif; ?>
            <form method="post" class="mt-6 space-y-5">
                <?php echo csrfField(); ?>
                <label class="block"><span class="label">Nama Admin</span><input class="input-field" name="nama" value="<?php echo e($kontak['nama'] ?? ''); ?>" required></label>
                <label class="block"><span class="label">Nomor WhatsApp (format: 08xxx atau 628xxx)</span><input class="input-field" name="no_wa" value="<?php echo e($kontak['no_wa'] ?? ''); ?>" required></label>
                <label class="block"><span class="label">Email Admin</span><input class="input-field" type="email" name="email" value="<?php echo e($kontak['email'] ?? ''); ?>" required></label>
                <label class="block"><span class="label">Jam Layanan</span><input class="input-field" name="jam_layanan" value="<?php echo e($kontak['jam_layanan'] ?? 'Senin - Jumat, 08.00 - 16.00 WIB'); ?>" required></label>
                <button class="rounded-2xl bg-blue-600 px-6 py-3 font-black text-white">Simpan</button>
            </form>
        </div>
    </div>
</section>

