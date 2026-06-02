<?php
require_once __DIR__ . '/../includes/init.php';
requireUser();
$pdo = requireDatabase('Dokumen Kelulusan', 'dashboard');
$user = currentUser($pdo);

$kode = trim((string) ($_GET['kode'] ?? ''));
if ($kode === '') {
    flash('error', 'Kode pendaftaran tidak ditemukan.');
    redirect(url('user/dashboard.php'));
}

$stmt = $pdo->prepare('SELECT p.*, b.nama AS nama_beasiswa, b.penyelenggara, b.kategori, b.deadline FROM pendaftar p JOIN beasiswa b ON b.id=p.beasiswa_id WHERE p.kode_pendaftaran = ? AND p.user_id = ? LIMIT 1');
$stmt->execute([$kode, (int) $user['id']]);
$data = $stmt->fetch() ?: null;

if (!$data) {
    flash('error', 'Data pendaftaran tidak ditemukan atau bukan milikmu.');
    redirect(url('user/dashboard.php'));
}

// Pastikan hanya yang Lulus yang bisa akses
if (!isLulusStatus($data['status'])) {
    flash('error', 'Dokumen kelulusan hanya tersedia untuk pendaftar yang dinyatakan lulus.');
    redirect(url('user/dashboard.php'));
}

$kontakAdmin = getKontakAdmin($pdo);
$tanggalPengumuman = $data['tanggal_pengumuman'] ?? null;
$tanggalDaftarUlangOffline = tanggalDaftarUlang($tanggalPengumuman);
$berkasWajib = berkasWajibDaftarUlang();

$pageTitle = 'Dokumen Kelulusan';
$active = 'dashboard';
$layout = 'user';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-[96rem] flex-col gap-6 px-4 py-6 sm:px-6 lg:flex-row lg:px-8">
    <?php require ROOT_PATH . '/includes/user_sidebar.php'; ?>
    <div class="min-w-0 flex-1 space-y-6">

        <div class="flex flex-wrap gap-3 no-print">
            <button onclick="window.print()" class="rounded-2xl bg-emerald-600 px-6 py-3 font-black text-white shadow-lg shadow-emerald-100">
                Unduh / Cetak Dokumen Kelulusan
            </button>
            <a href="<?php echo e(url('user/dashboard.php')); ?>" class="rounded-2xl border border-slate-200 bg-white px-6 py-3 font-black text-slate-700">
                Kembali ke Dashboard
            </a>
        </div>


        <div id="dokumenKelulusan" class="rounded-[2rem] bg-white p-8 shadow-xl shadow-slate-200/70 ring-1 ring-slate-100 sm:p-10">

        <div class="border-b-4 border-double border-emerald-600 pb-6 text-center">
                <div class="flex items-center justify-center gap-3 mb-2">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl text-lg font-black text-white shadow-xl shadow-blue-200" style="background: linear-gradient(135deg,#1d4ed8,#2563eb);">SS</span>
                    <div class="text-left">
                        <h2 class="text-xl font-black text-slate-950">Smart Scholarship</h2>
                        <p class="text-sm text-slate-500">Program Bantuan Pendidikan Akademik & Non Akademik</p>
                    </div>
                </div>
                <h3 class="mt-4 text-2xl font-black uppercase tracking-wider text-slate-950">Surat Keterangan Kelulusan</h3>
                <p class="text-sm text-slate-500 mt-1">Nomor: <?php echo e($data['kode_pendaftaran']); ?></p>
            </div>

     
            <div class="mt-8 grid gap-5 sm:grid-cols-2">
                <div class="rounded-2xl bg-emerald-50 p-5 ring-1 ring-emerald-100">
                    <p class="text-xs font-black uppercase tracking-widest text-emerald-700 mb-3">Data Penerima</p>
                    <div class="space-y-2 text-sm">
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">Nama Lengkap</span><span class="font-black text-slate-950"><?php echo e($data['nama_lengkap']); ?></span></div>
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">Email</span><span class="font-semibold text-slate-700"><?php echo e($data['email']); ?></span></div>
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">No. HP</span><span class="font-semibold text-slate-700"><?php echo e($data['no_hp']); ?></span></div>
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">Asal Instansi</span><span class="font-semibold text-slate-700"><?php echo e($data['asal_sekolah']); ?></span></div>
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">Jurusan</span><span class="font-semibold text-slate-700"><?php echo e($data['jurusan']); ?></span></div>
                    </div>
                </div>
                <div class="rounded-2xl bg-blue-50 p-5 ring-1 ring-blue-100">
                    <p class="text-xs font-black uppercase tracking-widest text-blue-700 mb-3">Informasi Beasiswa</p>
                    <div class="space-y-2 text-sm">
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">Nama Beasiswa</span><span class="font-black text-slate-950"><?php echo e($data['nama_beasiswa']); ?></span></div>
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">Penyelenggara</span><span class="font-semibold text-slate-700"><?php echo e($data['penyelenggara']); ?></span></div>
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">Kategori</span><span class="font-semibold text-slate-700"><?php echo e($data['kategori']); ?></span></div>
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">Status</span>
                            <span class="rounded-full px-3 py-0.5 text-xs font-black ring-1 <?php echo e(badgeStatusClass($data['status'])); ?>"><?php echo e(statusLabel($data['status'])); ?></span>
                        </div>
                        <div class="flex gap-2"><span class="w-36 text-slate-500 shrink-0">Tgl Pengumuman</span><span class="font-black text-emerald-700"><?php echo e(tanggalIndonesia($tanggalPengumuman)); ?></span></div>
                    </div>
                </div>
            </div>

          
            <?php if ($tanggalDaftarUlangOffline): ?>
            <div class="mt-6 rounded-2xl border-2 border-violet-200 bg-violet-50 p-6">
                <p class="text-xs font-black uppercase tracking-widest text-violet-700 mb-3">📅 Jadwal Daftar Ulang Offline</p>
                <div class="grid gap-4 sm:grid-cols-2 text-sm">
                    <div class="space-y-2">
                        <div class="flex gap-2"><span class="w-28 text-slate-500 shrink-0">Tanggal</span><span class="font-black text-violet-900"><?php echo e(tanggalIndonesia($tanggalDaftarUlangOffline)); ?></span></div>
                        <div class="flex gap-2"><span class="w-28 text-slate-500 shrink-0">Jam</span><span class="font-black text-slate-950">08.00 - 15.00 WIB</span></div>
                        <div class="flex gap-2"><span class="w-28 text-slate-500 shrink-0">Lokasi</span><span class="font-semibold text-slate-700">Kantor Smart Scholarship, Gedung Pendidikan Lantai 2</span></div>
                    </div>
                    <div class="rounded-xl bg-white p-4 ring-1 ring-violet-100">
                        <p class="text-xs font-black text-violet-700 mb-1">Catatan Penting</p>
                        <p class="text-xs leading-5 text-slate-600">Daftar ulang offline dilaksanakan 6 hari setelah tanggal pengumuman kelulusan. Pastikan kamu hadir tepat waktu dan membawa seluruh berkas yang diminta.</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="mt-6 rounded-2xl bg-amber-50 p-6 ring-1 ring-amber-100">
                <p class="text-xs font-black uppercase tracking-widest text-amber-700 mb-4">📋 Berkas yang Perlu Dibawa Saat Daftar Ulang</p>
                <div class="grid gap-2 sm:grid-cols-2">
                    <?php foreach ($berkasWajib as $i => $berkas): ?>
                        <div class="flex items-start gap-3 rounded-xl bg-white px-4 py-3 ring-1 ring-amber-100">
                            <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-amber-100 text-xs font-black text-amber-700"><?php echo $i + 1; ?></span>
                            <span class="text-sm text-slate-700"><?php echo e($berkas); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($kontakAdmin): ?>
            <div class="mt-6 rounded-2xl bg-slate-50 p-6 ring-1 ring-slate-100">
                <p class="text-xs font-black uppercase tracking-widest text-slate-600 mb-4">📞 Kontak Admin</p>
                <div class="space-y-2 text-sm">
                    <div class="flex gap-2"><span class="w-28 text-slate-500 shrink-0">Nama Admin</span><span class="font-black text-slate-950"><?php echo e($kontakAdmin['nama']); ?></span></div>
                    <div class="flex gap-2"><span class="w-28 text-slate-500 shrink-0">WhatsApp</span><span class="font-semibold text-slate-700"><?php echo e($kontakAdmin['no_wa']); ?></span></div>
                    <div class="flex gap-2"><span class="w-28 text-slate-500 shrink-0">Email</span><span class="font-semibold text-slate-700"><?php echo e($kontakAdmin['email']); ?></span></div>
                    <div class="flex gap-2"><span class="w-28 text-slate-500 shrink-0">Jam Layanan</span><span class="font-semibold text-slate-700"><?php echo e($kontakAdmin['jam_layanan']); ?></span></div>
                </div>
            </div>
            <?php endif; ?>

   
            <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-5">
                <p class="text-xs font-black uppercase tracking-widest text-rose-700 mb-2">⚠️ Catatan Penting</p>
                <p class="text-sm leading-6 text-rose-800">Pastikan kamu hadir sesuai jadwal daftar ulang offline dan membawa seluruh berkas yang diminta. <strong>Jika tidak hadir tanpa konfirmasi, status kelulusan dapat dibatalkan.</strong></p>
            </div>

            <div class="mt-8 border-t border-slate-200 pt-6 text-right text-sm text-slate-600">
                <p>Dikeluarkan pada: <?php echo e(tanggalIndonesia($tanggalPengumuman ?? date('Y-m-d'))); ?></p>
                <p class="mt-1 font-black text-slate-950">Smart Scholarship</p>
                <p class="text-xs text-slate-500">Program Bantuan Pendidikan</p>
            </div>
        </div>

  
        <div class="flex flex-wrap gap-3 no-print pb-6">
            <button onclick="window.print()" class="rounded-2xl bg-emerald-600 px-6 py-3 font-black text-white shadow-lg shadow-emerald-100">
                Unduh / Cetak Dokumen Kelulusan
            </button>
            <a href="<?php echo e(url('user/dashboard.php')); ?>" class="rounded-2xl border border-slate-200 bg-white px-6 py-3 font-black text-slate-700">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</section>

<style>
@page {
    margin: 1.5cm;
}

* {
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}

@media print {

    .no-print,
    header,
    nav,
    aside,
    footer,
    .footer,
    .wa-admin,
    .floating-wa,
    .whatsapp-button,
    [href*="wa.me"],
    [href*="whatsapp"],
    [class*="wa"],
    [class*="whatsapp"] {
        display: none !important;
        visibility: hidden !important;
    }

    a[href]:after,
    a::after {
        content: none !important;
        display: none !important;
    }

    body {
        background: #fff !important;
    }

    section {
        margin: 0 !important;
        padding: 0 !important;
        max-width: 100% !important;
    }

    #dokumenKelulusan {
        width: 100% !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        padding: 1.5rem !important;
        margin: 0 !important;
    }
}

</style>
<?php require ROOT_PATH . '/includes/footer.php'; ?>
