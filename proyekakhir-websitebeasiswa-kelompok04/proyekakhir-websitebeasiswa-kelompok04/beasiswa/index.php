<?php
require_once __DIR__ . '/../includes/init.php';
$pdo = requireDatabase('Daftar Beasiswa', 'beasiswa');
$kategori = trim((string) ($_GET['kategori'] ?? ''));
if ($kategori !== '' && !in_array($kategori, allowedKategori(), true)) {
    $kategori = '';
}
if ($kategori !== '') {
    $stmt = $pdo->prepare('SELECT * FROM beasiswa WHERE status = "aktif" AND kategori = ? ORDER BY (deadline < CURDATE()) ASC, deadline ASC');
    $stmt->execute([$kategori]);
    $beasiswaList = $stmt->fetchAll();
} else {
    $beasiswaList = $pdo->query('SELECT * FROM beasiswa WHERE status = "aktif" ORDER BY (deadline < CURDATE()) ASC, deadline ASC')->fetchAll();
}
$pageTitle = 'Daftar Beasiswa'; $active = 'beasiswa'; $layout = 'public';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="beasiswa-toolbar">
        <div class="beasiswa-toolbar__head">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.3em] text-blue-600">Daftar beasiswa</p>
                <h1 class="mt-2 text-3xl font-black text-slate-950 sm:text-4xl">Pilih Program Beasiswa Mahasiswa</h1>
                <p class="mt-2 max-w-2xl text-slate-500">Filter kategori Akademik atau Non Akademik, lalu lihat persyaratan dan periode pendaftarannya.</p>
            </div>
            <div class="beasiswa-toolbar__search">
                <input data-search class="input-field" placeholder="Cari nama, kategori, jalur, atau berkas...">
            </div>
        </div>
        <div class="mt-6 flex flex-wrap gap-2">
            <a class="rounded-full px-4 py-2 text-sm font-black transition <?php echo $kategori===''?'bg-blue-600 text-white shadow-lg shadow-blue-100':'bg-blue-50 text-blue-700 hover:bg-blue-100'; ?>" href="<?php echo e(url('beasiswa/index.php')); ?>">Semua</a>
            <?php foreach(allowedKategori() as $kat): ?>
                <a class="rounded-full px-4 py-2 text-sm font-black transition <?php echo $kategori===$kat?'bg-blue-600 text-white shadow-lg shadow-blue-100':'bg-blue-50 text-blue-700 hover:bg-blue-100'; ?>" href="<?php echo e(url('beasiswa/index.php?kategori=' . urlencode($kat))); ?>"><?php echo e($kat); ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="beasiswa-grid mt-7">
        <?php foreach ($beasiswaList as $beasiswa): ?><?php renderBeasiswaCard($beasiswa); ?><?php endforeach; ?>
    </div>
    <?php if (!$beasiswaList): ?><div class="mt-8 rounded-[1.5rem] bg-white p-8 text-center font-bold text-slate-500 shadow-lg">Belum ada data beasiswa untuk kategori ini.</div><?php endif; ?>
    <div data-empty-search class="hidden mt-8 rounded-[1.5rem] bg-white p-8 text-center font-bold text-slate-500 shadow-lg">Tidak ada beasiswa yang cocok.</div>
</section>
<?php require ROOT_PATH . '/includes/footer.php'; ?>
