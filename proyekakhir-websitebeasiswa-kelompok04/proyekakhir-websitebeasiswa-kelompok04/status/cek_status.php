<?php
require_once __DIR__ . '/../includes/init.php';
$pdo = requireDatabase('Cek Status', 'status');
$kode = trim((string) ($_GET['kode'] ?? $_POST['kode'] ?? ''));
$data = null;
$docs = [];
if ($kode !== '') {
    $stmt = $pdo->prepare('SELECT p.*, b.nama AS nama_beasiswa, b.penyelenggara, b.kategori, b.tanggal_mulai, b.deadline FROM pendaftar p JOIN beasiswa b ON b.id=p.beasiswa_id WHERE p.kode_pendaftaran = ? LIMIT 1');
    $stmt->execute([$kode]);
    $data = $stmt->fetch() ?: null;
    if ($data) {
        $docs = fetchPendaftarBerkas($pdo, (int) $data['id']);
    }
}
$kontakAdmin = getKontakAdmin($pdo);
$beasiswaLainDibuka = $pdo->query('SELECT * FROM beasiswa WHERE status = "aktif" AND deadline >= CURDATE() ORDER BY deadline ASC LIMIT 3')->fetchAll();
$pageTitle = 'Cek Status'; $active = 'status'; $layout = 'public';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
    <div class="rounded-[2.25rem] bg-white/90 p-6 shadow-2xl shadow-blue-100 ring-1 ring-white backdrop-blur sm:p-8">
        <p class="text-sm font-black uppercase tracking-[0.3em] text-blue-600">Cek status</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">Status Pendaftaran</h1>
        <p class="mt-2 text-slate-500">Masukkan kode yang didapat setelah submit form pendaftaran.</p>
        <form method="get" class="mt-7 flex flex-col gap-3 sm:flex-row">
            <input class="input-field" name="kode" value="<?php echo e($kode); ?>" placeholder="Contoh: BSW-20260514-A1B2C3" required>
            <button class="rounded-2xl bg-blue-600 px-6 py-3 font-black text-white">Cek</button>
        </form>
    </div>

    <?php if ($kode !== ''): ?>
        <div class="mt-6 rounded-[2.25rem] bg-white/90 p-6 shadow-xl shadow-slate-200/70 ring-1 ring-white backdrop-blur sm:p-8">
            <?php if (!$data): ?>
                <p class="font-bold text-rose-700">Kode pendaftaran tidak ditemukan.</p>
            <?php else: ?>
                <?php
                $status = $data['status'];
                $deadlinePassed = isDeadlinePassed($data['deadline']);
                $isLulus = isLulusStatus($status);
                $isTidakLulus = isTidakLulusStatus($status);
                $isInProgress = isInProgressStatus($status);
                $tanggalPengumuman = $data['tanggal_pengumuman'] ?? null;
                $tanggalDaftarUlangOffline = tanggalDaftarUlang($tanggalPengumuman);
                $berkasWajib = berkasWajibDaftarUlang();
                ?>

          \
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500">Kode Pendaftaran</p>
                        <h2 id="kodePendaftaran" class="mt-1 text-2xl font-black text-slate-950"><?php echo e($data['kode_pendaftaran']); ?></h2>
                    </div>
                    <button type="button" data-copy="#kodePendaftaran" class="no-print rounded-2xl bg-slate-950 px-4 py-2 text-sm font-black text-white">Salin Kode</button>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="mini-field"><p>Nama</p><b><?php echo e($data['nama_lengkap']); ?></b></div>
                    <div class="mini-field"><p>Beasiswa</p><b><?php echo e($data['nama_beasiswa']); ?></b></div>
                    <div class="mini-field"><p>Kategori</p><b><span class="rounded-full px-3 py-1 text-xs ring-1 <?php echo e(kategoriBadgeClass($data['kategori'])); ?>"><?php echo e($data['kategori']); ?></span></b></div>
                    <div class="mini-field"><p>Penyelenggara</p><b><?php echo e($data['penyelenggara']); ?></b></div>
                    <div class="mini-field"><p>Periode</p><b><?php echo e(periodePendaftaran($data['tanggal_mulai'], $data['deadline'])); ?></b></div>
                    <div class="mini-field"><p>Status</p><b><span class="rounded-full px-3 py-1 text-xs ring-1 <?php echo e(badgeStatusClass($status)); ?>"><?php echo e(statusLabel($status)); ?></span></b></div>
                </div>

       
                <?php if ($isTidakLulus): ?>
            
                <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-3xl">😔</span>
                        <h3 class="text-xl font-black text-rose-800">Hasil Seleksi</h3>
                    </div>
                    <p class="text-lg font-black text-rose-700">Mohon maaf, kamu belum dinyatakan lulus pada seleksi beasiswa ini.</p>
                    <p class="mt-2 text-slate-600 leading-6">Jangan berkecil hati. Kamu masih bisa mencoba kesempatan beasiswa lainnya yang tersedia. Terus semangat dan jangan berhenti mencoba!</p>
                    <?php if (!empty($data['catatan_admin'])): ?>
                        <div class="mt-4 rounded-xl bg-white p-4 ring-1 ring-rose-100">
                            <p class="text-xs font-black text-rose-700">Catatan dari Admin:</p>
                            <p class="mt-1 text-sm text-rose-800"><?php echo e($data['catatan_admin']); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if ($beasiswaLainDibuka): ?>
                    <div class="mt-5">
                        <p class="text-sm font-black text-slate-700 mb-3">Beasiswa lain yang masih dibuka:</p>
                        <div class="space-y-2">
                            <?php foreach ($beasiswaLainDibuka as $bl): ?>
                                <a href="<?php echo e(url('beasiswa/detail.php?id=' . (int) $bl['id'])); ?>" class="flex items-center justify-between rounded-xl bg-white px-4 py-3 ring-1 ring-rose-100 hover:ring-blue-200">
                                    <div>
                                        <p class="font-black text-slate-950 text-sm"><?php echo e($bl['nama']); ?></p>
                                        <p class="text-xs text-slate-500"><?php echo e(deadlineMessage($bl)); ?></p>
                                    </div>
                                    <span class="text-blue-600 font-black text-sm ml-3">→</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <a href="<?php echo e(url('beasiswa/index.php')); ?>" class="mt-4 inline-flex rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-black text-white">Lihat Semua Beasiswa</a>
                    </div>
                    <?php endif; ?>
                </div>

                <?php elseif ($isLulus): ?>
            
                <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-3xl">🎉</span>
                        <h3 class="text-xl font-black text-emerald-800">Hasil Seleksi</h3>
                    </div>
                    <p class="text-lg font-black text-emerald-700">Selamat, kamu dinyatakan lulus seleksi beasiswa ini!</p>
                    <p class="mt-2 text-slate-600 leading-6">Silakan unduh dokumen kelulusan dan ikuti jadwal daftar ulang offline sesuai informasi yang tertera.</p>
                    <?php if (!empty($data['catatan_admin'])): ?>
                        <div class="mt-3 rounded-xl bg-white p-4 ring-1 ring-emerald-100">
                            <p class="text-xs font-black text-emerald-700">Catatan dari Admin:</p>
                            <p class="mt-1 text-sm text-emerald-800"><?php echo e($data['catatan_admin']); ?></p>
                        </div>
                    <?php endif; ?>

                 
                    <div class="mt-4 flex items-center gap-2 flex-wrap">
                        <span class="rounded-full bg-emerald-600 px-3 py-1 text-xs font-black text-white">✓ Lulus</span>
                        <span class="text-slate-300">→</span>
                        <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo in_array($status, ['Menunggu Daftar Ulang','Sudah Daftar Ulang']) ? 'bg-violet-100 text-violet-700 ring-violet-200' : 'bg-slate-100 text-slate-400 ring-slate-200'; ?>">
                            Daftar Ulang
                        </span>
                        <span class="text-slate-300">→</span>
                        <span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo $status === 'Sudah Daftar Ulang' ? 'bg-teal-100 text-teal-700 ring-teal-200' : 'bg-slate-100 text-slate-400 ring-slate-200'; ?>">
                            Selesai
                        </span>
                    </div>
                </div>

                <?php if ($tanggalDaftarUlangOffline): ?>
                <div class="mt-4 rounded-2xl bg-violet-50 p-5 ring-1 ring-violet-100">
                    <p class="text-xs font-black uppercase tracking-widest text-violet-700 mb-3">📅 Jadwal Daftar Ulang Offline</p>
                    <div class="grid gap-3 sm:grid-cols-2 text-sm">
                        <div class="space-y-2">
                            <div class="flex gap-2"><span class="w-24 text-slate-500 shrink-0">Tanggal</span><span class="font-black text-violet-900"><?php echo e(tanggalIndonesia($tanggalDaftarUlangOffline)); ?></span></div>
                            <div class="flex gap-2"><span class="w-24 text-slate-500 shrink-0">Jam</span><span class="font-bold text-slate-950">08.00 - 15.00 WIB</span></div>
                            <div class="flex gap-2"><span class="w-24 text-slate-500 shrink-0">Lokasi</span><span class="font-bold text-slate-700">Kantor Smart Scholarship, Gedung Pendidikan Lantai 2</span></div>
                        </div>
                        <div class="rounded-xl bg-white p-3 ring-1 ring-violet-100">
                            <p class="text-xs font-black text-violet-700 mb-1">Catatan</p>
                            <p class="text-xs leading-5 text-slate-600">6 hari setelah tanggal pengumuman (<?php echo e(tanggalIndonesia($tanggalPengumuman)); ?>). Hadir tepat waktu dengan seluruh berkas lengkap.</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

               
                <div class="mt-4 rounded-2xl bg-amber-50 p-5 ring-1 ring-amber-100">
                    <p class="text-xs font-black uppercase tracking-widest text-amber-700 mb-3">📋 Berkas yang Perlu Dibawa</p>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <?php foreach ($berkasWajib as $i => $berkas): ?>
                            <div class="flex items-start gap-2 rounded-xl bg-white px-3 py-2 ring-1 ring-amber-100">
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-amber-100 text-xs font-black text-amber-700"><?php echo $i+1; ?></span>
                                <span class="text-sm text-slate-700"><?php echo e($berkas); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    ⚠️ Pastikan kamu hadir sesuai jadwal daftar ulang offline dan membawa seluruh berkas yang diminta. <strong>Jika tidak hadir tanpa konfirmasi, status kelulusan dapat dibatalkan.</strong>
                </div>

                <?php if ($kontakAdmin): ?>
                <div class="mt-4 rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-100">
                    <p class="text-xs font-black uppercase tracking-widest text-slate-600 mb-3">📞 Kontak Admin</p>
                    <div class="grid gap-3 sm:grid-cols-2 text-sm">
                        <div class="space-y-1">
                            <div class="flex gap-2"><span class="w-24 text-slate-500 shrink-0">Nama</span><span class="font-bold"><?php echo e($kontakAdmin['nama']); ?></span></div>
                            <div class="flex gap-2"><span class="w-24 text-slate-500 shrink-0">WhatsApp</span><span class="font-bold"><?php echo e($kontakAdmin['no_wa']); ?></span></div>
                            <div class="flex gap-2"><span class="w-24 text-slate-500 shrink-0">Email</span><span class="font-bold"><?php echo e($kontakAdmin['email']); ?></span></div>
                            <div class="flex gap-2"><span class="w-24 text-slate-500 shrink-0">Jam Layanan</span><span class="font-bold"><?php echo e($kontakAdmin['jam_layanan']); ?></span></div>
                        </div>
                        <div>
                            <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $kontakAdmin['no_wa'])); ?>?text=<?php echo e(urlencode('Halo Admin, saya ' . $data['nama_lengkap'] . ' dengan kode ' . $data['kode_pendaftaran'] . ' ingin bertanya mengenai daftar ulang.')); ?>" target="_blank"
                                class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-4 py-2.5 text-sm font-black text-white">
                                💬 Hubungi Admin via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

    
                <?php if (!isUser()): ?>
                <div class="mt-4 rounded-2xl bg-blue-50 p-4 ring-1 ring-blue-100">
                    <p class="text-sm font-black text-blue-700">Login untuk mengunduh dokumen kelulusan</p>
                    <a href="<?php echo e(url('auth/login.php')); ?>" class="mt-2 inline-flex rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-black text-white">Login Sekarang</a>
                </div>
                <?php else: ?>
                <div class="mt-4">
                    <a href="<?php echo e(url('user/dokumen_kelulusan.php?kode=' . urlencode($data['kode_pendaftaran']))); ?>" class="inline-flex rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-100">
                        Unduh Dokumen Kelulusan
                    </a>
                </div>
                <?php endif; ?>

                <?php else: ?>
              
                <div class="mt-6 rounded-2xl bg-blue-50 p-5 ring-1 ring-blue-100">
                    <?php if ($status === 'Terdaftar' && !$deadlinePassed): ?>
                        <p class="font-black text-blue-800">Pendaftaran kamu sudah diterima.</p>
                        <p class="mt-2 text-sm text-slate-600 leading-6">Pengumuman kelulusan akan diinformasikan setelah deadline pendaftaran berakhir dan proses seleksi selesai.</p>
                    <?php elseif ($status === 'Terdaftar' && $deadlinePassed): ?>
                        <p class="font-black text-blue-800">Deadline pendaftaran telah berakhir.</p>
                        <p class="mt-2 text-sm text-slate-600 leading-6">Pendaftaranmu akan segera diproses dan dicek oleh admin. Silakan tunggu pengumuman hasil seleksi.</p>
                    <?php elseif ($status === 'Diproses'): ?>
                        <p class="font-black text-blue-800">Pendaftaran kamu sedang diproses oleh admin.</p>
                        <p class="mt-2 text-sm text-slate-600 leading-6">Silakan tunggu pengumuman hasil seleksi. Kami akan segera memproses berkas kamu.</p>
                    <?php elseif ($status === 'Dicek'): ?>
                        <p class="font-black text-blue-800">Pendaftaran kamu sedang dalam tahap pengecekan akhir.</p>
                        <p class="mt-2 text-sm text-slate-600 leading-6">Berkas dan data pendaftaranmu sedang diverifikasi. Hasil seleksi akan segera diumumkan.</p>
                    <?php else: ?>
                        <p class="font-black text-blue-800">Status: <?php echo e(statusLabel($status)); ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

      
                <?php if ($docs && !$isTidakLulus): ?>
                    <div class="mt-5 rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-100">
                        <h3 class="font-black text-slate-950">Berkas yang sudah diupload</h3>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            <?php foreach($docs as $doc): ?>
                                <a class="rounded-2xl bg-white px-4 py-3 text-sm font-bold text-blue-700 ring-1 ring-slate-100" target="_blank" href="<?php echo e(url($doc['file_path'])); ?>"><?php echo e($doc['nama_persyaratan']); ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php require ROOT_PATH . '/includes/footer.php'; ?>
