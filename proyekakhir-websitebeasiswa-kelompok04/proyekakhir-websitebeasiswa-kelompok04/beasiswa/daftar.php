<?php
require_once __DIR__ . '/../includes/init.php';
requireUser();
$pdo = requireDatabase('Daftar Beasiswa', 'daftar');
$id = (int) ($_GET['id'] ?? 0);
$beasiswaList = $pdo->query('SELECT id, nama, kategori FROM beasiswa WHERE status="aktif" ORDER BY kategori ASC, nama ASC')->fetchAll();
if ($id <= 0 && $beasiswaList) {
    $id = (int) $beasiswaList[0]['id'];
}
$beasiswa = null;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM beasiswa WHERE id = ? AND status="aktif" LIMIT 1');
    $stmt->execute([$id]);
    $beasiswa = $stmt->fetch() ?: null;
}
if (!$beasiswa) {
    flash('error', 'Pilih beasiswa yang masih aktif.');
    redirect(url('beasiswa/index.php'));
}
$requiredDocs = requiredBerkasList($beasiswa['persyaratan_berkas'] ?? '', (string) $beasiswa['kategori']);
$user = currentUser($pdo);
$pageTitle = 'Form Pendaftaran'; $active = 'daftar'; $layout = 'public';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
    <div class="grid gap-6 lg:grid-cols-[.8fr_1.2fr]">
        <aside class="rounded-[2.25rem] bg-white/90 p-6 shadow-2xl shadow-blue-100 ring-1 ring-white backdrop-blur">
            <?php renderBeasiswaBanner($beasiswa, 'h-56'); ?>
            <h2 class="mt-6 text-2xl font-black text-slate-950"><?php echo e($beasiswa['nama']); ?></h2>
            <p class="mt-2 font-semibold text-slate-500"><?php echo e($beasiswa['penyelenggara']); ?></p>
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(kategoriBadgeClass((string) $beasiswa['kategori'])); ?>"><?php echo e($beasiswa['kategori']); ?></span>
                <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(registrationStatusClass($beasiswa)); ?>"><?php echo e(registrationStatusText($beasiswa)); ?></span>
            </div>
            <div class="mt-5 rounded-3xl bg-amber-50 p-4 text-sm font-bold text-amber-800 ring-1 ring-amber-100">
                <?php echo e(deadlineMessage($beasiswa)); ?>
            </div>
            <h3 class="mt-6 font-black text-slate-950">Berkas yang perlu disiapkan</h3>
            <div class="mt-3 space-y-2">
                <?php foreach($requiredDocs as $i => $doc): ?>
                    <div class="rounded-2xl bg-slate-50 p-3 text-sm font-bold text-slate-700 ring-1 ring-slate-100"><?php echo e($i + 1); ?>. <?php echo e($doc); ?></div>
                <?php endforeach; ?>
            </div>
        </aside>
        <div class="rounded-[2.25rem] bg-white/90 p-6 shadow-2xl shadow-blue-100 ring-1 ring-white backdrop-blur sm:p-8">
            <p class="text-sm font-black uppercase tracking-[0.3em] text-blue-600">Form pendaftaran</p>
            <h1 class="mt-2 text-4xl font-black text-slate-950">Daftar Beasiswa</h1>
            <p class="mt-2 text-slate-500">Lengkapi data diri dan upload semua berkas melalui satu kolom upload.</p>
            <form data-register-form method="post" action="<?php echo e(url('beasiswa/proses_daftar.php')); ?>" enctype="multipart/form-data" class="mt-8 grid gap-5 md:grid-cols-2">
                <?php echo csrfField(); ?>
                <label class="md:col-span-2"><span class="label">Pilih Beasiswa</span><select class="input-field" name="beasiswa_id" required onchange="window.location.href='<?php echo e(url('beasiswa/daftar.php?id=')); ?>' + this.value"><?php foreach($beasiswaList as $b): ?><option value="<?php echo e($b['id']); ?>" <?php echo (int)$beasiswa['id']===(int)$b['id']?'selected':''; ?>><?php echo e($b['nama'] . ' - ' . $b['kategori']); ?></option><?php endforeach; ?></select></label>
                <label><span class="label">Nama Lengkap</span><input class="input-field" name="nama_lengkap" value="<?php echo e($user['nama_lengkap'] ?? ''); ?>" placeholder="Masukkan nama lengkap" required></label>
                <label><span class="sr-only">Email</span><input class="input-field" type="email" name="email" value="<?php echo e($user['email'] ?? ''); ?>" placeholder="Masukkan email Anda" required></label>
                <label><span class="label">Nomor HP</span><input class="input-field" name="no_hp" value="<?php echo e($user['no_hp'] ?? ''); ?>" placeholder="Masukkan nomor HP" required></label>
                <label><span class="label">Asal Kampus</span><input class="input-field" name="asal_sekolah" value="<?php echo e($user['asal_perguruan'] ?? ''); ?>" placeholder="Masukkan asal kampus" required></label>
                <label><span class="label">Tanggal Lahir</span><input class="input-field" type="date" name="tanggal_lahir" value="<?php echo e($user['tanggal_lahir'] ?? ''); ?>" required></label>
                <label><span class="label">Jurusan/Program Studi</span><input class="input-field" name="jurusan" value="<?php echo e($user['jurusan'] ?? ''); ?>" placeholder="Masukkan jurusan" required></label>
                <label><span class="label">Nilai/IPK dikonversi 0-100</span><input class="input-field" type="number" step="0.01" min="0" max="100" name="nilai_rata" required></label>
                <label><span class="label">Penghasilan Orang Tua</span><input class="input-field" type="number" min="0" name="penghasilan_ortu" placeholder="Contoh: 3000000" required></label>
                <div class="md:col-span-2 rounded-[1.5rem] bg-slate-50 p-5 ring-1 ring-slate-100">
                    <h3 class="font-black text-slate-950">Upload Berkas</h3>
                    <p class="mt-1 text-sm font-semibold text-slate-500">Pilih satu atau beberapa file sekaligus. Format PDF/JPG/JPEG/PNG/DOC/DOCX, maksimal 5 MB per file.</p>
                    <label class="mt-4 block rounded-2xl bg-white p-4 ring-1 ring-slate-100">
                        <span class="label">Berkas Pendaftaran</span>
                        <input class="input-field" type="file" name="berkas_upload[]" multiple required>
                    </label>
                </div>
                <div class="md:col-span-2"><button class="w-full rounded-2xl bg-blue-600 px-6 py-4 font-black text-white shadow-lg shadow-blue-100 transition hover:bg-blue-700">Kirim Pendaftaran</button></div>
            </form>
        </div>
    </div>
</section>
<?php require ROOT_PATH . '/includes/footer.php'; ?>
