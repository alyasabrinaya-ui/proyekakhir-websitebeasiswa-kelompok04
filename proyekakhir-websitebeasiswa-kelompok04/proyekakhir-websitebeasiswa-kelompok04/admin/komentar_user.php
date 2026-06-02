<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
$pdo = requireDatabase('Komentar User', 'komentar');
$komentarList = $pdo->query('SELECT k.*, b.nama AS nama_beasiswa, b.kategori FROM komentar k JOIN beasiswa b ON b.id=k.beasiswa_id ORDER BY k.created_at DESC')->fetchAll();
$komentarByKategori = ['Akademik' => [], 'Non Akademik' => []];
foreach ($komentarList as $komentar) {
    $kategori = (string) ($komentar['kategori'] ?? 'Akademik');
    if (!isset($komentarByKategori[$kategori])) {
        $komentarByKategori[$kategori] = [];
    }
    $komentarByKategori[$kategori][] = $komentar;
}
$pageTitle = 'Komentar User'; $active = 'komentar'; $layout = 'admin';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-7xl flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/admin_sidebar.php'; ?>
    <div class="min-w-0 flex-1 rounded-[2rem] bg-white/80 p-6 shadow-2xl shadow-slate-200 ring-1 ring-white backdrop-blur sm:p-8">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-black text-slate-950">Komentar User</h1>
                <p class="mt-2 text-slate-500">Komentar dari user ditampilkan sebagai masukan dan referensi admin.</p>
            </div>
            <span class="rounded-2xl bg-blue-50 px-4 py-2 text-sm font-black text-blue-700"><?php echo e(count($komentarList)); ?> komentar</span>
        </div>

        <div class="mt-6 grid gap-6">
            <?php foreach (allowedKategori() as $kategori): ?>
                <?php $items = $komentarByKategori[$kategori] ?? []; ?>
                <div class="overflow-hidden rounded-[1.5rem] border border-slate-100 bg-white shadow-lg shadow-slate-100">
                    <div class="flex items-center justify-between bg-slate-50 px-5 py-4">
                        <div>
                            <h2 class="text-xl font-black text-slate-950"><?php echo e($kategori); ?></h2>
                            <p class="text-sm font-semibold text-slate-500"><?php echo e(count($items)); ?> komentar</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(kategoriBadgeClass($kategori)); ?>"><?php echo e($kategori); ?></span>
                    </div>
                    <div class="overflow-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-blue-50 text-xs font-black uppercase text-blue-800">
                                <tr><th class="px-4 py-4">No</th><th class="px-4 py-4">Nama User</th><th class="px-4 py-4">Beasiswa</th><th class="px-4 py-4">Komentar</th><th class="px-4 py-4">Tanggal</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if (!$items): ?><tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada komentar untuk kategori ini.</td></tr><?php endif; ?>
                                <?php foreach ($items as $i => $k): ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-4"><?php echo e($i + 1); ?></td>
                                        <td class="px-4 py-4 font-black text-slate-950"><?php echo e($k['nama']); ?></td>
                                        <td class="px-4 py-4 text-slate-600"><?php echo e($k['nama_beasiswa']); ?></td>
                                        <td class="max-w-md px-4 py-4 text-slate-600"><?php echo e($k['isi_komentar']); ?></td>
                                        <td class="px-4 py-4 text-slate-500"><?php echo e(tanggalIndonesia($k['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

