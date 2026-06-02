<?php
require_once __DIR__ . '/../includes/init.php';
$pdo = requireDatabase('Detail Beasiswa', 'beasiswa');
$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM beasiswa WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$beasiswa = $stmt->fetch();
if (!$beasiswa) { flash('error', 'Data beasiswa tidak ditemukan.'); redirect(url('beasiswa/index.php')); }
$requiredDocs = requiredBerkasList($beasiswa['persyaratan_berkas'] ?? '', (string) $beasiswa['kategori']);
$open = isRegistrationOpen($beasiswa['tanggal_mulai'] ?? null, (string) $beasiswa['deadline']);
$pageTitle = 'Detail ' . $beasiswa['nama']; $active = 'beasiswa'; $layout = 'public';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <a class="mb-5 inline-flex rounded-2xl bg-white px-4 py-2 text-sm font-black text-blue-700 shadow-lg shadow-blue-100" href="<?php echo e(url('beasiswa/index.php')); ?>">Kembali</a>
    <div class="grid gap-6 lg:grid-cols-[.95fr_1.05fr]">
        <div class="rounded-[2.25rem] bg-white/90 p-6 shadow-2xl shadow-blue-100 ring-1 ring-white backdrop-blur">
            <?php renderBeasiswaBanner($beasiswa, 'h-72'); ?>
            <h1 class="mt-7 text-4xl font-black text-slate-950"><?php echo e($beasiswa['nama']); ?></h1>
            <p class="mt-2 font-semibold text-slate-500"><?php echo e($beasiswa['penyelenggara']); ?></p>
            <div class="mt-5 flex flex-wrap gap-2">
                <span class="rounded-full px-4 py-2 text-sm font-black ring-1 <?php echo e(kategoriBadgeClass((string) $beasiswa['kategori'])); ?>"><?php echo e($beasiswa['kategori']); ?></span>
                <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-black text-slate-700"><?php echo e($beasiswa['jalur']); ?></span>
                <span class="rounded-full px-4 py-2 text-sm font-black ring-1 <?php echo e(registrationStatusClass($beasiswa)); ?>"><?php echo e(registrationStatusText($beasiswa)); ?></span>
            </div>
            <div class="mt-6 rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-100">
                <p class="text-sm font-black text-slate-500">Periode Pendaftaran</p>
                <p class="mt-1 text-lg font-black text-slate-950"><?php echo e(periodePendaftaran($beasiswa['tanggal_mulai'], $beasiswa['deadline'])); ?></p>
                <p class="mt-1 text-sm font-bold text-amber-700"><?php echo e(deadlineMessage($beasiswa)); ?></p>
            </div>
            <?php if ($open): ?>
                <a href="<?php echo e(url('beasiswa/daftar.php?id=' . (int) $beasiswa['id'])); ?>" class="mt-7 block rounded-2xl bg-blue-600 px-6 py-4 text-center font-black text-white shadow-lg shadow-blue-100">Daftar Sekarang</a>
            <?php else: ?>
                <div class="mt-7 rounded-2xl bg-slate-100 px-6 py-4 text-center font-black text-slate-500">Pendaftaran belum dibuka atau sudah ditutup</div>
            <?php endif; ?>
        </div>
        <div class="space-y-6">
            <div class="rounded-[2.25rem] bg-white/90 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white"><h2 class="text-xl font-black text-slate-950">Deskripsi</h2><p class="mt-3 leading-8 text-slate-600"><?php echo nl2br(e($beasiswa['deskripsi'])); ?></p></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="info-row"><span>1</span><div><p>Target Penerima</p><b><?php echo e($beasiswa['target_penerima']); ?></b></div></div>
                <div class="info-row"><span>2</span><div><p>Periode</p><b><?php echo e(periodePendaftaran($beasiswa['tanggal_mulai'], $beasiswa['deadline'])); ?></b></div></div>
                <div class="info-row"><span>3</span><div><p>Kuota</p><b><?php echo e($beasiswa['kuota']); ?> orang</b></div></div>
                <div class="info-row"><span>4</span><div><p>Nominal</p><b><?php echo e(rupiah($beasiswa['nominal'])); ?></b></div></div>
            </div>
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-[2.25rem] bg-white/90 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white"><h2 class="text-xl font-black text-slate-950">Tentang Beasiswa</h2><p class="prose-text mt-3 leading-8 text-slate-600"><?php echo nl2br(e($beasiswa['tentang'])); ?></p></div>
                <div class="rounded-[2.25rem] bg-white/90 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white"><h2 class="text-xl font-black text-slate-950">Persyaratan</h2><p class="prose-text mt-3 leading-8 text-slate-600"><?php echo nl2br(e($beasiswa['persyaratan'])); ?></p></div>
            </div>
            <div class="rounded-[2.25rem] bg-white/90 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white">
                <h2 class="text-xl font-black text-slate-950">Berkas yang Perlu Disiapkan</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <?php foreach($requiredDocs as $i => $doc): ?>
                        <div class="rounded-2xl bg-slate-50 p-4 text-sm font-bold text-slate-700 ring-1 ring-slate-100"><span class="mr-2 text-blue-700"><?php echo e($i + 1); ?>.</span><?php echo e($doc); ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="rounded-[2.25rem] bg-white/90 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white"><h2 class="text-xl font-black text-slate-950">Benefit</h2><p class="prose-text mt-3 leading-8 text-slate-600"><?php echo nl2br(e($beasiswa['benefit'])); ?></p></div>
        </div>
    </div>
</section>
<?php require ROOT_PATH . '/includes/footer.php'; ?>
