<?php
require_once __DIR__ . '/../includes/init.php';
requireUser();
$pdo = requireDatabase('Dashboard', 'dashboard');
$user = currentUser($pdo);
$pageTitle = 'Dashboard';
$active = 'dashboard';
$layout = 'user';

$pilihanKategori = (string) ($user['jalur_beasiswa'] ?? 'Akademik');
if (!in_array($pilihanKategori, allowedKategori(), true)) {
    $pilihanKategori = 'Akademik';
}

$rekomendasi = $pdo->prepare('SELECT * FROM beasiswa WHERE status = "aktif" AND kategori = ? ORDER BY (deadline < CURDATE()) ASC, deadline ASC LIMIT 6');
$rekomendasi->execute([$pilihanKategori]);
$beasiswaList = $rekomendasi->fetchAll();
if (!$beasiswaList) {
    $beasiswaList = $pdo->query('SELECT * FROM beasiswa WHERE status = "aktif" ORDER BY (deadline < CURDATE()) ASC, deadline ASC LIMIT 6')->fetchAll();
}

$stmt = $pdo->prepare('SELECT p.*, b.nama AS nama_beasiswa, b.kategori, b.deadline FROM pendaftar p JOIN beasiswa b ON b.id=p.beasiswa_id WHERE p.user_id=? ORDER BY p.created_at DESC LIMIT 10');
$stmt->execute([(int) $user['id']]);
$pendaftaran = $stmt->fetchAll();

$closing = $pdo->query('SELECT * FROM beasiswa WHERE status = "aktif" AND tanggal_mulai <= CURDATE() AND deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) ORDER BY deadline ASC LIMIT 4')->fetchAll();

// Beasiswa lain yang masih dibuka (untuk tampilan "tidak lulus")
$beasiswaLainDibuka = $pdo->query('SELECT * FROM beasiswa WHERE status = "aktif" AND deadline >= CURDATE() ORDER BY deadline ASC LIMIT 3')->fetchAll();

$kontakAdmin = getKontakAdmin($pdo);

require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-[96rem] flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/user_sidebar.php'; ?>

    <div class="min-w-0 flex-1 space-y-6">

        <div class="dashboard-hero relative overflow-hidden rounded-[2.6rem] p-6 text-white shadow-2xl shadow-blue-200 sm:p-8">
            <div class="smart-grid absolute inset-0 opacity-25"></div>
            <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/20 blur-3xl"></div>
            <div class="absolute -bottom-24 left-1/2 h-72 w-72 rounded-full bg-cyan-200/20 blur-3xl"></div>
            <div class="relative">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.32em] text-blue-100">Dashboard Mahasiswa</p>
                    <h1 class="mt-3 text-3xl font-black leading-tight sm:text-5xl">Halo, <?php echo e($user['nama_lengkap']); ?></h1>
                    <p class="mt-3 max-w-2xl leading-7 text-blue-50">Lengkapi profil, pilih beasiswa yang sesuai, dan pantau status pendaftaranmu dari dashboard ini.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="<?php echo e(url('beasiswa/index.php')); ?>" class="rounded-2xl bg-white px-5 py-3 text-sm font-black text-blue-700 shadow-xl shadow-blue-950/10">Cari Beasiswa</a>
                        <a href="<?php echo e(url('user/profile.php')); ?>" class="rounded-2xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-black text-white backdrop-blur hover:bg-white/20">Lengkapi Profil</a>
                    </div>
                </div>
            </div>
        </div>

    
        <?php if ($closing): ?>
            <div class="rounded-[2rem] border border-amber-200 bg-amber-50/95 p-5 shadow-xl shadow-amber-100">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[0.24em] text-amber-700">Perlu dicek</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-950">Beasiswa hampir tutup</h2>
                    </div>
                    <a href="<?php echo e(url('beasiswa/index.php')); ?>" class="rounded-2xl bg-amber-600 px-4 py-2 text-sm font-black text-white">Lihat semua</a>
                </div>
                <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
                    <?php foreach($closing as $row): ?>
                        <a class="rounded-2xl bg-white p-4 text-sm font-bold text-slate-700 ring-1 ring-amber-100 transition hover:-translate-y-0.5 hover:shadow-lg" href="<?php echo e(url('beasiswa/detail.php?id=' . (int) $row['id'])); ?>">
                            <span class="block line-clamp-2 text-base font-black text-slate-950"><?php echo e($row['nama']); ?></span>
                            <span class="mt-2 block text-amber-700"><?php echo e(deadlineMessage($row)); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

       
        <?php if ($pendaftaran): ?>
        <div class="section-card rounded-[2rem] bg-white/95 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.22em] text-blue-600">Status Pendaftaran</p>
                    <h2 class="mt-1 text-2xl font-black text-slate-950">Pantau perkembangan pendaftaranmu.</h2>
                </div>
                <span class="rounded-full bg-slate-50 px-4 py-2 text-sm font-black text-slate-600 ring-1 ring-slate-100"><?php echo e(count($pendaftaran)); ?> pendaftaran</span>
            </div>

            <div class="mt-5 space-y-4">
                <?php foreach ($pendaftaran as $row): ?>
                    <?php
                    $status = $row['status'];
                    $deadlinePassed = isDeadlinePassed($row['deadline']);
                    $isLulus = isLulusStatus($status);
                    $isTidakLulus = isTidakLulusStatus($status);
                    $isInProgress = isInProgressStatus($status);
                    $tanggalPengumuman = $row['tanggal_pengumuman'] ?? null;
                    $tanggalDaftarUlangOffline = tanggalDaftarUlang($tanggalPengumuman);
                    ?>

                    <?php if ($isTidakLulus): ?>
                 
                    <div class="rounded-[2rem] border border-rose-200 bg-rose-50 p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-3 mb-3">
                                    <span class="text-2xl">😔</span>
                                    <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(badgeStatusClass($status)); ?>"><?php echo e(statusLabel($status)); ?></span>
                                </div>
                                <h3 class="text-lg font-black text-slate-950"><?php echo e($row['nama_beasiswa']); ?></h3>
                                <p class="text-xs text-slate-500 mt-1"><?php echo e($row['kode_pendaftaran']); ?> · <?php echo e($row['kategori']); ?></p>

                                <div class="mt-4 rounded-2xl bg-white p-4 ring-1 ring-rose-100">
                                    <p class="font-black text-rose-700 mb-1">Mohon maaf, kamu belum dinyatakan lulus pada seleksi beasiswa ini.</p>
                                    <p class="text-sm text-slate-600 leading-6">Jangan berkecil hati. Kamu masih bisa mencoba kesempatan beasiswa lainnya yang tersedia.</p>
                                    <?php if (!empty($row['catatan_admin'])): ?>
                                        <div class="mt-3 rounded-xl bg-rose-50 p-3 ring-1 ring-rose-100">
                                            <p class="text-xs font-black text-rose-700">Catatan dari Admin:</p>
                                            <p class="mt-1 text-sm text-rose-800"><?php echo e($row['catatan_admin']); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php if ($beasiswaLainDibuka): ?>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="<?php echo e(url('beasiswa/index.php')); ?>" class="rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-black text-white">Lihat Beasiswa Lainnya</a>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php elseif ($isLulus): ?>
              
                    <div class="rounded-[2rem] border border-emerald-200 bg-emerald-50 p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-3 mb-3">
                                    <span class="text-2xl">🎉</span>
                                    <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(badgeStatusClass($status)); ?>"><?php echo e(statusLabel($status)); ?></span>
                                </div>
                                <h3 class="text-lg font-black text-slate-950"><?php echo e($row['nama_beasiswa']); ?></h3>
                                <p class="text-xs text-slate-500 mt-1"><?php echo e($row['kode_pendaftaran']); ?> · <?php echo e($row['kategori']); ?></p>

                 
                                <div class="mt-4 flex items-center gap-2 flex-wrap">
                                    <span class="rounded-full bg-emerald-600 px-3 py-1 text-xs font-black text-white">✓ Lulus</span>
                                    <span class="text-slate-300">→</span>
                                    <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo in_array($status, ['Menunggu Daftar Ulang','Sudah Daftar Ulang','Tidak Daftar Ulang']) ? 'bg-violet-100 text-violet-700 ring-violet-200' : 'bg-slate-100 text-slate-400 ring-slate-200'; ?>">
                                        <?php echo in_array($status, ['Sudah Daftar Ulang']) ? '✓ Daftar Ulang' : 'Daftar Ulang'; ?>
                                    </span>
                                    <span class="text-slate-300">→</span>
                                    <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo $status === 'Sudah Daftar Ulang' ? 'bg-teal-100 text-teal-700 ring-teal-200' : 'bg-slate-100 text-slate-400 ring-slate-200'; ?>">
                                        Selesai
                                    </span>
                                </div>

                                <div class="mt-4 rounded-2xl bg-white p-4 ring-1 ring-emerald-100">

                                    <?php if ($status === 'Sudah Daftar Ulang'): ?>
                                        <p class="font-black text-teal-700 mb-1">Selamat, proses daftar ulang kamu sudah selesai.</p>
                                        <p class="text-sm text-slate-600 leading-6">
                                            Kamu sudah menyelesaikan seluruh tahapan beasiswa. 
                                        </p>

                                    <?php elseif ($status === 'Menunggu Daftar Ulang'): ?>
                                        <p class="font-black text-emerald-700 mb-1">Selamat, kamu dinyatakan lulus seleksi beasiswa ini!</p>
                                        <p class="text-sm text-slate-600 leading-6">
                                            Silakan unduh dokumen kelulusan dan ikuti jadwal daftar ulang offline sesuai informasi yang tertera.
                                        </p>

                                    <?php elseif ($status === 'Tidak Daftar Ulang'): ?>
                                        <p class="font-black text-amber-700 mb-1">Status kelulusan kamu dibatalkan.</p>
                                        <p class="text-sm text-slate-600 leading-6">
                                            Karena tidak melakukan daftar ulang sesuai jadwal yang ditentukan, status penerimaan beasiswa dinyatakan batal.
                                        </p>

                                    <?php else: ?>
                                        <p class="font-black text-emerald-700 mb-1">Selamat, kamu dinyatakan lulus seleksi beasiswa ini!</p>
                                        <p class="text-sm text-slate-600 leading-6">
                                            Silakan ikuti informasi selanjutnya dari admin beasiswa.
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($row['catatan_admin'])): ?>
                                        <div class="mt-3 rounded-xl bg-emerald-50 p-3 ring-1 ring-emerald-100">
                                            <p class="text-xs font-black text-emerald-700">Catatan dari Admin:</p>
                                            <p class="mt-1 text-sm text-emerald-800"><?php echo e($row['catatan_admin']); ?></p>
                                        </div>
                                    <?php endif; ?>

                                </div>

                          
                                <?php if ($tanggalDaftarUlangOffline && $status !== 'Sudah Daftar Ulang'): ?>
                                <div class="mt-3 rounded-2xl bg-violet-50 p-4 ring-1 ring-violet-100">
                                    <p class="text-xs font-black text-violet-700 mb-2">📅 Jadwal Daftar Ulang Offline</p>
                                    <p class="text-sm font-black text-slate-950"><?php echo e(tanggalIndonesia($tanggalDaftarUlangOffline)); ?> &nbsp;|&nbsp; 08.00 - 15.00 WIB</p>
                                    <p class="text-xs text-slate-500 mt-1">6 hari setelah tanggal pengumuman kelulusan (<?php echo e(tanggalIndonesia($tanggalPengumuman)); ?>)</p>
                                    <p class="text-xs font-bold text-rose-600 mt-2">⚠️ Pastikan hadir tepat waktu. Ketidakhadiran tanpa konfirmasi dapat membatalkan status kelulusan.</p>
                                </div>
                                <?php endif; ?>

                                <?php if ($status === 'Sudah Daftar Ulang'): ?>
                                <div class="mt-3 rounded-2xl bg-teal-50 p-4 ring-1 ring-teal-100">
                                    <p class="text-sm font-black text-teal-700">✅ Kamu telah berhasil melakukan daftar ulang.</p>
                                </div>
                                <?php endif; ?>

                            </div>
                        </div>
                        <?php if ($status !== 'Sudah Daftar Ulang'): ?>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="<?php echo e(url('user/dokumen_kelulusan.php?kode=' . urlencode($row['kode_pendaftaran']))); ?>" class="rounded-2xl bg-emerald-600 px-5 py-2.5 text-sm font-black text-white shadow-lg shadow-emerald-100">
                                Unduh Dokumen Kelulusan
                            </a>
                            <?php if ($kontakAdmin): ?>
                            <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $kontakAdmin['no_wa'])); ?>" target="_blank" class="rounded-2xl border border-emerald-200 bg-white px-5 py-2.5 text-sm font-black text-emerald-700">
                                Hubungi Admin
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php elseif ($isInProgress): ?>
           
                    <div class="flex flex-col gap-3 rounded-[2rem] border border-blue-100 bg-blue-50/70 p-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(badgeStatusClass($status)); ?>"><?php echo e(statusLabel($status)); ?></span>
                            </div>
                            <p class="font-black text-slate-950"><?php echo e($row['nama_beasiswa']); ?></p>
                            <p class="mt-1 text-sm text-slate-500"><?php echo e($row['kode_pendaftaran']); ?> · <?php echo e($row['kategori']); ?></p>
                            <div class="mt-3 rounded-xl bg-white p-3 ring-1 ring-blue-100 text-sm text-slate-600">
                                <?php if ($status === 'Terdaftar' && !$deadlinePassed): ?>
                                    Pendaftaran kamu sudah diterima. Pengumuman kelulusan akan diinformasikan setelah deadline pendaftaran berakhir dan proses seleksi selesai.
                                <?php elseif ($status === 'Terdaftar' && $deadlinePassed): ?>
                                    Deadline pendaftaran sudah berakhir. Pendaftaranmu sedang memasuki tahap diproses dan dicek oleh admin.
                                <?php elseif ($status === 'Diproses'): ?>
                                    Pendaftaran kamu sedang diproses dan dicek oleh admin. Silakan tunggu pengumuman hasil seleksi.
                                <?php elseif ($status === 'Dicek'): ?>
                                    Berkas dan data pendaftaranmu sedang dalam tahap pengecekan akhir. Hasil seleksi akan segera diumumkan.
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php else: ?>
            
                    <div class="flex flex-col gap-3 rounded-[2rem] border border-slate-100 bg-white p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-black text-slate-950"><?php echo e($row['nama_beasiswa']); ?></p>
                            <p class="mt-1 text-sm text-slate-500"><?php echo e($row['kode_pendaftaran']); ?> · <?php echo e($row['kategori']); ?></p>
                        </div>
                        <span class="w-fit rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(badgeStatusClass($status)); ?>"><?php echo e(statusLabel($status)); ?></span>
                    </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="section-card rounded-[2rem] bg-white/95 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white">
            <p class="text-sm font-black uppercase tracking-[0.22em] text-blue-600">Status Pendaftaran</p>
            <p class="mt-3 text-slate-500">Kamu belum mendaftar beasiswa apapun. Pilih beasiswa yang sesuai dan kirim pendaftaranmu.</p>
        </div>
        <?php endif; ?>

        <div class="grid gap-4 xl:grid-cols-2">
            <a href="<?php echo e(url('beasiswa/index.php?kategori=Akademik')); ?>" class="category-card group relative overflow-hidden rounded-[2rem] border border-blue-100 bg-white/95 p-6 shadow-xl shadow-blue-100/70 ring-1 ring-white transition hover:-translate-y-1 hover:shadow-2xl">
                <div class="absolute right-0 top-0 h-32 w-32 rounded-full bg-blue-100 blur-2xl"></div>
                <div class="relative">
                    <p class="text-sm font-black uppercase tracking-[0.25em] text-blue-600">Pendaftaran Beasiswa</p>
                    <h3 class="mt-2 text-2xl font-black text-slate-950">Jalur Akademik</h3>
                    <p class="mt-2 max-w-xl leading-7 text-slate-600">Cocok untuk mahasiswa dengan prestasi akademik, riset, atau karya tulis.</p>
                    <span class="mt-5 inline-flex rounded-2xl bg-blue-600 px-5 py-3 text-sm font-black text-white">Lihat Beasiswa Akademik</span>
                </div>
            </a>
            <a href="<?php echo e(url('beasiswa/index.php?kategori=Non+Akademik')); ?>" class="category-card group relative overflow-hidden rounded-[2rem] border border-fuchsia-100 bg-white/95 p-6 shadow-xl shadow-fuchsia-100/70 ring-1 ring-white transition hover:-translate-y-1 hover:shadow-2xl">
                <div class="absolute right-0 top-0 h-32 w-32 rounded-full bg-fuchsia-100 blur-2xl"></div>
                <div class="relative">
                    <p class="text-sm font-black uppercase tracking-[0.25em] text-fuchsia-600">Pendaftaran Beasiswa</p>
                    <h3 class="mt-2 text-2xl font-black text-slate-950">Jalur Non Akademik</h3>
                    <p class="mt-2 max-w-xl leading-7 text-slate-600">Cocok untuk mahasiswa aktif di organisasi, seni, olahraga, atau komunitas.</p>
                    <span class="mt-5 inline-flex rounded-2xl bg-fuchsia-600 px-5 py-3 text-sm font-black text-white">Lihat Beasiswa Non Akademik</span>
                </div>
            </a>
        </div>

     
        <div class="section-card rounded-[2rem] bg-white/95 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.22em] text-blue-600">Rekomendasi</p>
                    <h2 class="mt-1 text-2xl font-black text-slate-950">Beasiswa <?php echo e($pilihanKategori); ?></h2>
                </div>
                <a href="<?php echo e(url('beasiswa/index.php?kategori=' . urlencode($pilihanKategori))); ?>" class="text-sm font-black text-blue-700">Lihat kategori ini →</a>
            </div>
            <div class="mt-5 grid gap-5 md:grid-cols-2 2xl:grid-cols-3">
                <?php foreach ($beasiswaList as $beasiswa): ?><?php renderBeasiswaCard($beasiswa); ?><?php endforeach; ?>
            </div>
        </div>

    </div>
</section>
<?php require ROOT_PATH . '/includes/footer.php'; ?>