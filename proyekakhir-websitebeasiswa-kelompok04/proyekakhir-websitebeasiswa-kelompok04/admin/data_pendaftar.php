<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
$pdo = requireDatabase('Data Pendaftar', 'pendaftar');

// Filter / search
$search = trim((string) ($_GET['q'] ?? ''));
$filterStatus = trim((string) ($_GET['STATUS'] ?? ''));

$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(p.nama_lengkap LIKE ? OR p.email LIKE ? OR p.kode_pendaftaran LIKE ? OR b.nama LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filterStatus !== '' && in_array($filterStatus, allowedStatuses(), true)) {
    $where[] = 'p.status = ?';
    $params[] = $filterStatus;
}
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("SELECT p.*, b.nama AS nama_beasiswa, b.kategori, b.deadline FROM pendaftar p JOIN beasiswa b ON b.id=p.beasiswa_id $whereSQL ORDER BY p.created_at DESC");
$stmt->execute($params);
$pendaftar = $stmt->fetchAll();
$berkasMap = fetchBerkasMap($pdo, array_column($pendaftar, 'id'));
$pageTitle = 'Data Pendaftar'; $active = 'pendaftar'; $layout = 'admin';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-[96rem] flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/admin_sidebar.php'; ?>
    <div class="min-w-0 flex-1 rounded-[2.5rem] bg-white/80 p-6 shadow-2xl shadow-slate-200 ring-1 ring-white backdrop-blur sm:p-8">
        <h1 class="text-3xl font-black text-slate-950">Data Pendaftar</h1>
        <p class="mt-2 text-slate-500">Cek pendaftar beserta seluruh berkas upload dan kelola status seleksi.</p>

        <form method="get" class="mt-5 flex flex-col gap-3 sm:flex-row">
            <input class="input-field flex-1" name="q" value="<?php echo e($search); ?>" placeholder="Cari nama, email, kode, atau beasiswa...">
            <select class="input-field sm:w-64" name="STATUS">
                <option value="">Semua Status</option>
                <?php foreach(allowedStatuses() as $s): ?>
                    <option value="<?php echo e($s); ?>" <?php echo $filterStatus===$s?'selected':''; ?>><?php echo e($s); ?></option>
                <?php endforeach; ?>
            </select>
            <button class="rounded-2xl bg-blue-600 px-5 py-2.5 font-black text-white">Cari</button>
            <?php if ($search !== '' || $filterStatus !== ''): ?>
                <a href="<?php echo e(url('admin/data_pendaftar.php')); ?>" class="rounded-2xl bg-slate-100 px-5 py-2.5 font-black text-slate-700">Reset</a>
            <?php endif; ?>
        </form>

        <div class="mt-6 overflow-auto rounded-[1.5rem] border border-slate-100 bg-white">
            <table class="min-w-[1400px] w-full text-left text-sm">
                <thead class="bg-blue-50 text-xs font-black uppercase text-blue-800">
                    <tr>
                        <th class="px-4 py-4">Kode</th>
                        <th class="px-4 py-4">Nama</th>
                        <th class="px-4 py-4">Beasiswa</th>
                        <th class="px-4 py-4">Nilai</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4">Tgl Pengumuman</th>
                        <th class="px-4 py-4">Berkas Upload</th>
                        <th class="px-4 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                <?php if(!$pendaftar): ?>
                    <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Tidak ada data pendaftar yang sesuai.</td></tr>
                <?php endif; ?>
                <?php foreach($pendaftar as $p): ?>
                    <?php $docs = $berkasMap[(int)$p['id']] ?? []; ?>
                    <?php $deadlinePassed = isDeadlinePassed($p['deadline']); ?>
                    <tr class="align-top hover:bg-slate-50">
                        <td class="px-4 py-4 font-bold text-slate-700"><?php echo e($p['kode_pendaftaran']); ?></td>
                        <td class="px-4 py-4">
                            <b class="text-slate-950"><?php echo e($p['nama_lengkap']); ?></b>
                            <p class="text-xs text-slate-500"><?php echo e($p['email']); ?></p>
                            <p class="text-xs text-slate-500"><?php echo e($p['no_hp']); ?></p>
                        </td>
                        <td class="px-4 py-4 text-slate-600">
                            <b class="text-slate-950"><?php echo e($p['nama_beasiswa']); ?></b><br>
                            <span class="mt-1 inline-flex rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(kategoriBadgeClass($p['kategori'])); ?>"><?php echo e($p['kategori']); ?></span>
                            <?php if ($deadlinePassed): ?>
                                <span class="mt-1 inline-flex rounded-full px-2 py-1 text-xs font-black ring-1 bg-slate-50 text-slate-500 ring-slate-200">Deadline lewat</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-4"><?php echo e($p['nilai_rata']); ?></td>
                        <td class="px-4 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(badgeStatusClass($p['status'])); ?>"><?php echo e($p['status']); ?></span>
                        </td>
                        <td class="px-4 py-4 text-xs text-slate-600">
                            <?php if ($p['tanggal_pengumuman']): ?>
                                <b><?php echo e(tanggalIndonesia($p['tanggal_pengumuman'])); ?></b>
                                <?php $tdu = tanggalDaftarUlang($p['tanggal_pengumuman']); ?>
                                <?php if ($tdu && isLulusStatus($p['status'])): ?>
                                    <p class="text-violet-600 mt-1">Daftar Ulang: <?php echo e(tanggalIndonesia($tdu)); ?></p>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-4">
                            <?php if($docs): ?>
                                <div class="space-y-2">
                                    <?php foreach($docs as $doc): ?>
                                        <a class="block rounded-xl bg-blue-50 px-3 py-2 font-bold text-blue-700 ring-1 ring-blue-100" target="_blank" href="<?php echo e(url($doc['file_path'])); ?>"><?php echo e($doc['nama_persyaratan']); ?></a>
                                    <?php endforeach; ?>
                                </div>
                            <?php elseif($p['berkas']): ?>
                                <a class="font-black text-blue-700" target="_blank" href="<?php echo e(url($p['berkas'])); ?>">Lihat berkas lama</a>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-4">
                            <form method="post" action="<?php echo e(url('admin/update_status.php')); ?>" class="space-y-2">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="id" value="<?php echo e($p['id']); ?>">
                                <select class="input-field !py-2" name="status">
                                    <?php foreach(allowedStatuses() as $s): ?>
                                        <option <?php echo $p['status']===$s?'selected':''; ?>><?php echo e($s); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input class="input-field !py-2" type="date" name="tanggal_pengumuman"
                                    value="<?php echo e($p['tanggal_pengumuman'] ?? ''); ?>"
                                    placeholder="Tanggal pengumuman">
                                <textarea class="input-field min-h-20 !py-2" name="catatan_admin" placeholder="Catatan admin"><?php echo e($p['catatan_admin']); ?></textarea>
                                <button class="rounded-xl bg-blue-600 px-3 py-2 font-bold text-white w-full">Update</button>
                            </form>
                            <form class="mt-2" method="post" action="<?php echo e(url('admin/hapus_pendaftar.php')); ?>" data-confirm="Hapus data pendaftar ini?">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="id" value="<?php echo e($p['id']); ?>">
                                <button class="rounded-xl bg-rose-50 px-3 py-2 font-bold text-rose-700 w-full">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

