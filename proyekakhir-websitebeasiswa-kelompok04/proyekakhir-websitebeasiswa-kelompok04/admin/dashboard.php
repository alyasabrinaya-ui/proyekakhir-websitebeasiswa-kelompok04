<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
$pdo = requireDatabase('Dashboard Admin', 'dashboard');
$pageTitle = 'Dashboard Admin';
$active = 'dashboard';
$layout = 'admin';

$stats = [
    'Total Beasiswa' => (int) $pdo->query('SELECT COUNT(*) FROM beasiswa')->fetchColumn(),
    'Akademik' => (int) $pdo->query('SELECT COUNT(*) FROM beasiswa WHERE kategori="Akademik"')->fetchColumn(),
    'Non Akademik' => (int) $pdo->query('SELECT COUNT(*) FROM beasiswa WHERE kategori="Non Akademik"')->fetchColumn(),
];
$totalPendaftar = (int) $pdo->query('SELECT COUNT(*) FROM pendaftar')->fetchColumn();
$menunggu = (int) $pdo->query('SELECT COUNT(*) FROM pendaftar WHERE status IN ("Terdaftar","Diproses","Dicek")')->fetchColumn();
$diterima = (int) $pdo->query('SELECT COUNT(*) FROM pendaftar WHERE status IN ("Lulus","Menunggu Daftar Ulang","Sudah Daftar Ulang")')->fetchColumn();
$ditolak = (int) $pdo->query('SELECT COUNT(*) FROM pendaftar WHERE status = "Tidak Lulus"')->fetchColumn();
$beasiswaDibuka = (int) $pdo->query('SELECT COUNT(*) FROM beasiswa WHERE status="aktif" AND tanggal_mulai <= CURDATE() AND deadline >= CURDATE()')->fetchColumn();
$beasiswaTutup = (int) $pdo->query('SELECT COUNT(*) FROM beasiswa WHERE deadline < CURDATE()')->fetchColumn();

$komentar = $pdo->query('SELECT k.*, b.nama AS nama_beasiswa, b.kategori FROM komentar k JOIN beasiswa b ON b.id=k.beasiswa_id ORDER BY k.created_at DESC LIMIT 8')->fetchAll();
$komentarByKategori = ['Akademik' => [], 'Non Akademik' => []];
foreach ($komentar as $row) {
    $kategoriKomentar = (string) ($row['kategori'] ?? 'Akademik');
    if (isset($komentarByKategori[$kategoriKomentar])) {
        $komentarByKategori[$kategoriKomentar][] = $row;
    }
}

$closing = $pdo->query('SELECT * FROM beasiswa WHERE status="aktif" AND tanggal_mulai <= CURDATE() AND deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) ORDER BY deadline ASC LIMIT 5')->fetchAll();
$latestPendaftar = $pdo->query('SELECT p.*, b.nama AS nama_beasiswa, b.kategori FROM pendaftar p JOIN beasiswa b ON b.id=p.beasiswa_id ORDER BY p.created_at DESC LIMIT 5')->fetchAll();

require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-[96rem] flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/admin_sidebar.php'; ?>

    <div class="min-w-0 flex-1 space-y-6">
        <div class="admin-hero relative overflow-hidden rounded-[2.6rem] p-6 text-white shadow-2xl shadow-slate-300 sm:p-8">
            <div class="smart-grid absolute inset-0 opacity-20"></div>
            <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-blue-300/25 blur-3xl"></div>
            <div class="absolute -bottom-24 left-1/2 h-72 w-72 rounded-full bg-fuchsia-300/15 blur-3xl"></div>
            <div class="relative flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.32em] text-blue-100">Panel Admin</p>
                    <h1 class="mt-3 text-3xl font-black leading-tight sm:text-5xl">Kelola data beasiswa dengan rapi.</h1>
                    <p class="mt-3 max-w-2xl leading-7 text-blue-50">Pantau program yang sedang dibuka, pendaftar terbaru, dan komentar mahasiswa dari satu halaman.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="<?php echo e(url('admin/tambah_beasiswa.php')); ?>" class="rounded-2xl bg-white px-5 py-3 text-sm font-black text-blue-700 shadow-xl shadow-slate-950/10">Tambah Beasiswa</a>
                    <a href="<?php echo e(url('admin/data_pendaftar.php')); ?>" class="rounded-2xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-black text-white backdrop-blur hover:bg-white/20">Lihat Pendaftar</a>
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <div class="section-card rounded-[2rem] bg-white/95 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[0.22em] text-amber-600">Deadline</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-950">Hampir Tutup</h2>
                    </div>
                    <a href="<?php echo e(url('admin/data_beasiswa.php')); ?>" class="rounded-2xl bg-slate-950 px-4 py-2 text-xs font-black text-white">Kelola</a>
                </div>
                <div class="mt-5 space-y-3">
                    <?php if(!$closing): ?>
                        <p class="rounded-2xl bg-slate-50 p-4 text-sm font-semibold text-slate-500 ring-1 ring-slate-100">Belum ada beasiswa yang hampir tutup.</p>
                    <?php endif; ?>
                    <?php foreach($closing as $row): ?>
                        <a href="<?php echo e(url('admin/edit_beasiswa.php?id=' . (int) $row['id'])); ?>" class="block rounded-2xl bg-amber-50 p-4 ring-1 ring-amber-100 transition hover:-translate-y-0.5 hover:bg-amber-100/70">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-black text-slate-950"><?php echo e($row['nama']); ?></p>
                                    <p class="mt-1 text-sm font-bold text-amber-700"><?php echo e(deadlineMessage($row)); ?></p>
                                </div>
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(kategoriBadgeClass((string) $row['kategori'])); ?>"><?php echo e($row['kategori']); ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="section-card rounded-[2rem] bg-white/95 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[0.22em] text-fuchsia-600">Review</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-950">Status Seleksi</h2>
                    </div>
                </div>
                <div class="mt-5 grid gap-3">
                    <div class="rounded-2xl bg-amber-50 p-4 ring-1 ring-amber-100"><p class="text-sm font-black text-amber-700">Menunggu</p><b class="mt-1 block text-3xl text-slate-950"><?php echo e($menunggu); ?></b></div>
                    <div class="rounded-2xl bg-emerald-50 p-4 ring-1 ring-emerald-100"><p class="text-sm font-black text-emerald-700">Diterima</p><b class="mt-1 block text-3xl text-slate-950"><?php echo e($diterima); ?></b></div>
                    <div class="rounded-2xl bg-rose-50 p-4 ring-1 ring-rose-100"><p class="text-sm font-black text-rose-700">Ditolak</p><b class="mt-1 block text-3xl text-slate-950"><?php echo e($ditolak); ?></b></div>
                </div>
            </div>
        </div>

        <div class="section-card rounded-[2rem] bg-white/95 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.22em] text-blue-600">Pendaftar</p>
                    <h2 class="mt-1 text-2xl font-black text-slate-950">Pendaftaran Terbaru</h2>
                </div>
                <a href="<?php echo e(url('admin/data_pendaftar.php')); ?>" class="text-sm font-black text-blue-700">Lihat semua</a>
            </div>
            <div class="mt-5 overflow-hidden rounded-[1.5rem] border border-slate-100 bg-white">
                <?php if(!$latestPendaftar): ?><p class="p-5 text-sm font-semibold text-slate-500">Belum ada pendaftar.</p><?php endif; ?>
                <?php foreach($latestPendaftar as $row): ?>
                    <div class="flex flex-col gap-3 border-b border-slate-100 p-4 last:border-0 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-black text-slate-950"><?php echo e($row['nama_lengkap']); ?></p>
                            <p class="mt-1 text-sm text-slate-500"><?php echo e($row['nama_beasiswa']); ?> - <?php echo e($row['kategori']); ?></p>
                        </div>
                        <span class="w-fit rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(badgeStatusClass((string) $row['status'])); ?>"><?php echo e($row['status']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="section-card rounded-[2rem] bg-white/95 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.22em] text-blue-600">Komentar</p>
                    <h2 class="mt-1 text-2xl font-black text-slate-950">Komentar Terbaru</h2>
                </div>
                <a href="<?php echo e(url('admin/komentar_user.php')); ?>" class="rounded-2xl bg-slate-950 px-4 py-2 text-xs font-black text-white">Lihat semua</a>
            </div>
            <div class="mt-5 grid gap-4 lg:grid-cols-2">
                <?php foreach(allowedKategori() as $kategoriKomentar): ?>
                    <div class="rounded-[1.6rem] bg-slate-50 p-4 ring-1 ring-slate-100">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-black text-slate-950"><?php echo e($kategoriKomentar); ?></h3>
                            <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(kategoriBadgeClass($kategoriKomentar)); ?>"><?php echo e(count($komentarByKategori[$kategoriKomentar] ?? [])); ?></span>
                        </div>
                        <div class="mt-3 space-y-3">
                            <?php if (empty($komentarByKategori[$kategoriKomentar])): ?><p class="rounded-2xl bg-white p-4 text-sm font-semibold text-slate-500 ring-1 ring-slate-100">Belum ada komentar.</p><?php endif; ?>
                            <?php foreach(($komentarByKategori[$kategoriKomentar] ?? []) as $k): ?>
                                <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-100">
                                    <p class="font-black text-slate-950"><?php echo e($k['nama']); ?></p>
                                    <p class="mt-1 text-sm font-bold text-slate-500"><?php echo e($k['nama_beasiswa']); ?></p>
                                    <p class="line-clamp-2 mt-2 text-sm leading-6 text-slate-600"><?php echo e($k['isi_komentar']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
