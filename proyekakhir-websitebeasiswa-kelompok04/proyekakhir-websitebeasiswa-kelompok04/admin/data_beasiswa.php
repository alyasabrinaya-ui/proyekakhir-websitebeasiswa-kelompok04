<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
$pdo = requireDatabase('Data Beasiswa', 'beasiswa');
$kategori = trim((string) ($_GET['kategori'] ?? ''));
if ($kategori !== '' && in_array($kategori, allowedKategori(), true)) {
    $stmt = $pdo->prepare('SELECT * FROM beasiswa WHERE kategori=? ORDER BY (deadline < CURDATE()) ASC, deadline ASC');
    $stmt->execute([$kategori]);
    $beasiswaList = $stmt->fetchAll();
} else {
    $beasiswaList = $pdo->query('SELECT * FROM beasiswa ORDER BY (deadline < CURDATE()) ASC, deadline ASC')->fetchAll();
    $kategori = '';
}
$pageTitle = 'Data Beasiswa'; $active = 'beasiswa'; $layout = 'admin';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-7xl flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/admin_sidebar.php'; ?>
    <div class="min-w-0 flex-1 rounded-[2.5rem] bg-white/80 p-6 shadow-2xl shadow-slate-200 ring-1 ring-white backdrop-blur sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"><div><h1 class="text-3xl font-black text-slate-950">Data Beasiswa</h1><p class="mt-1 text-slate-500">Kelola beasiswa Akademik dan Non Akademik beserta jadwal dan persyaratan upload.</p></div><a class="rounded-2xl bg-blue-600 px-5 py-3 text-sm font-black text-white" href="<?php echo e(url('admin/tambah_beasiswa.php')); ?>">Tambah Beasiswa</a></div>
        <div class="mt-5 flex flex-wrap gap-2">
            <a class="rounded-full px-4 py-2 text-sm font-black <?php echo $kategori===''?'bg-blue-600 text-white':'bg-blue-50 text-blue-700'; ?>" href="<?php echo e(url('admin/data_beasiswa.php')); ?>">Semua</a>
            <?php foreach(allowedKategori() as $kat): ?><a class="rounded-full px-4 py-2 text-sm font-black <?php echo $kategori===$kat?'bg-blue-600 text-white':'bg-blue-50 text-blue-700'; ?>" href="<?php echo e(url('admin/data_beasiswa.php?kategori=' . urlencode($kat))); ?>"><?php echo e($kat); ?></a><?php endforeach; ?>
        </div>
        <div class="mt-6 overflow-auto rounded-[1.5rem] border border-slate-100 bg-white">
            <table class="min-w-[1150px] w-full text-left text-sm"><thead class="bg-blue-50 text-xs font-black uppercase text-blue-800"><tr><th class="px-4 py-4">No</th><th class="px-4 py-4">Nama Beasiswa</th><th class="px-4 py-4">Kategori</th><th class="px-4 py-4">Periode</th><th class="px-4 py-4">Status</th><th class="px-4 py-4">Jalur</th><th class="px-4 py-4">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100">
            <?php foreach($beasiswaList as $i => $b): ?><tr class="hover:bg-slate-50"><td class="px-4 py-4"><?php echo e($i+1); ?></td><td class="px-4 py-4"><b class="text-slate-950"><?php echo e($b['nama']); ?></b><p class="text-xs text-slate-500"><?php echo e($b['penyelenggara']); ?></p></td><td class="px-4 py-4"><span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(kategoriBadgeClass($b['kategori'])); ?>"><?php echo e($b['kategori']); ?></span></td><td class="px-4 py-4 text-slate-600"><?php echo e(periodePendaftaran($b['tanggal_mulai'], $b['deadline'])); ?><p class="mt-1 text-xs font-bold text-amber-700"><?php echo e(deadlineMessage($b)); ?></p></td><td class="px-4 py-4"><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-black text-blue-700"><?php echo e($b['status']); ?></span></td><td class="px-4 py-4 text-slate-600"><?php echo e($b['jalur']); ?></td><td class="px-4 py-4"><div class="flex gap-2"><a class="rounded-xl bg-blue-50 px-3 py-2 font-bold text-blue-700" href="<?php echo e(url('admin/edit_beasiswa.php?id=' . (int)$b['id'])); ?>">Edit</a><form method="post" action="<?php echo e(url('admin/hapus_beasiswa.php')); ?>" data-confirm="Yakin ingin menghapus beasiswa ini?"><?php echo csrfField(); ?><input type="hidden" name="id" value="<?php echo e($b['id']); ?>"><button class="rounded-xl bg-rose-50 px-3 py-2 font-bold text-rose-700">Hapus</button></form></div></td></tr><?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
</section>

