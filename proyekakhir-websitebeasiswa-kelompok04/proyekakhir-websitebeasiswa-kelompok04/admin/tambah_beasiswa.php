<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $pdo = db();
        $d = cleanBeasiswaInput();
        $stmt = $pdo->prepare('INSERT INTO beasiswa (nama, penyelenggara, kategori, jalur, target_penerima, deskripsi, tentang, persyaratan, persyaratan_berkas, benefit, kuota, nominal, tanggal_mulai, deadline, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$d['nama'], $d['penyelenggara'], $d['kategori'], $d['jalur'], $d['target_penerima'], $d['deskripsi'], $d['tentang'], $d['persyaratan'], $d['persyaratan_berkas'], $d['benefit'], $d['kuota'], $d['nominal'], $d['tanggal_mulai'], $d['deadline'], $d['status']]);
        flash('success', 'Beasiswa berhasil ditambahkan.');
        redirect(url('admin/data_beasiswa.php'));
    } catch (Throwable $error) { flash('error', $error->getMessage()); }
}
$pageTitle = 'Tambah Beasiswa'; $active = 'beasiswa'; $layout = 'admin';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-7xl flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/admin_sidebar.php'; ?>
    <div class="min-w-0 flex-1 rounded-[2.5rem] bg-white/80 p-6 shadow-2xl shadow-slate-200 ring-1 ring-white backdrop-blur sm:p-8">
        <a class="text-sm font-black text-blue-700" href="<?php echo e(url('admin/data_beasiswa.php')); ?>">Kembali</a><h1 class="mt-3 text-3xl font-black text-slate-950">Tambah Beasiswa</h1>
        <p class="mt-2 text-slate-500">Lengkapi data beasiswa, jadwal pendaftaran, dan berkas yang perlu diupload.</p>
        <form method="post" class="mt-6 rounded-[1.8rem] bg-white p-6 shadow-lg shadow-slate-100 ring-1 ring-slate-100"><?php echo csrfField(); ?><?php renderBeasiswaFormFields(null); ?><button class="mt-6 rounded-2xl bg-blue-600 px-6 py-3 font-black text-white shadow-lg shadow-blue-100">Simpan Beasiswa</button></form>
    </div>
</section>

