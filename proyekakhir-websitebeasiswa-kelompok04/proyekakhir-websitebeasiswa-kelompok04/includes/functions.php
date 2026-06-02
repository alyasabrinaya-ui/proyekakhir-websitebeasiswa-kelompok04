<?php
declare(strict_types=1);

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        throw new RuntimeException('Token keamanan tidak valid. Refresh halaman lalu coba lagi.');
    }
}

function isUser(): bool
{
    return !empty($_SESSION['user_id']);
}

function isAdmin(): bool
{
    return !empty($_SESSION['admin_login']);
}

function requireUser(): void
{
    if (!isUser()) {
        flash('error', 'Silakan login terlebih dahulu untuk mendaftar beasiswa.');
        redirect(url('auth/login.php'));
    }
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        flash('error', 'Silakan login menggunakan akun admin.');
        redirect(url('auth/login.php'));
    }
}

function currentUser(PDO $pdo): ?array
{
    if (!isUser()) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch() ?: null;

    if (!$user) {
        unset($_SESSION['user_id'], $_SESSION['user_name']);
    }

    return $user;
}

function requireDatabase(string $title = 'Database Error', string $active = 'home'): PDO
{
    try {
        return db();
    } catch (Throwable $error) {
        $pageTitle = $title;
        $layout = 'public';
        require ROOT_PATH . '/includes/header.php';
        renderDbError($error->getMessage());
        require ROOT_PATH . '/includes/footer.php';
        exit;
    }
}

function backUrl(string $fallback): string
{
    $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
    return $referer !== '' ? $referer : $fallback;
}

function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function tanggalIndonesia(?string $tanggal): string
{
    if (!$tanggal) {
        return '-';
    }
    $timestamp = strtotime($tanggal);
    if (!$timestamp) {
        return '-';
    }
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    return date('j', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}

function validDate(string $date): bool
{
    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    return $parsed instanceof DateTime && $parsed->format('Y-m-d') === $date;
}

function allowedKategori(): array
{
    return ['Akademik', 'Non Akademik'];
}

function allowedStatuses(): array
{
    return ['Terdaftar', 'Diproses', 'Dicek', 'Lulus', 'Tidak Lulus', 'Menunggu Daftar Ulang', 'Sudah Daftar Ulang', 'Tidak Daftar Ulang'];
}

function allowedStatusesAdmin(): array
{
    return allowedStatuses();
}

function badgeStatusClass(string $status): string
{
    $classes = [
        'Terdaftar'            => 'bg-amber-50 text-amber-700 ring-amber-200',
        'Diproses'             => 'bg-blue-50 text-blue-700 ring-blue-200',
        'Dicek'                => 'bg-sky-50 text-sky-700 ring-sky-200',
        'Lulus'                => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Tidak Lulus'          => 'bg-rose-50 text-rose-700 ring-rose-200',
        'Menunggu Daftar Ulang'=> 'bg-violet-50 text-violet-700 ring-violet-200',
        'Sudah Daftar Ulang'   => 'bg-teal-50 text-teal-700 ring-teal-200',
        'Tidak Daftar Ulang'   => 'bg-slate-50 text-slate-500 ring-slate-200',
        // legacy
        'Menunggu'  => 'bg-amber-50 text-amber-700 ring-amber-200',
        'Diterima'  => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Ditolak'   => 'bg-rose-50 text-rose-700 ring-rose-200',
    ];
    return $classes[$status] ?? 'bg-slate-50 text-slate-700 ring-slate-200';
}

function isDeadlinePassed(string $deadline): bool
{
    return strtotime($deadline . ' 23:59:59') < time();
}

function isLulusStatus(string $status): bool
{
    return in_array($status, ['Lulus', 'Menunggu Daftar Ulang', 'Sudah Daftar Ulang', 'Tidak Daftar Ulang'], true);
}

function isTidakLulusStatus(string $status): bool
{
    return $status === 'Tidak Lulus';
}

function isInProgressStatus(string $status): bool
{
    return in_array($status, ['Terdaftar', 'Diproses', 'Dicek'], true);
}

function tanggalDaftarUlang(?string $tanggalPengumuman): ?string
{
    if (!$tanggalPengumuman) {
        return null;
    }
    $ts = strtotime($tanggalPengumuman . ' +6 days');
    return $ts ? date('Y-m-d', $ts) : null;
}

function getKontakAdmin(PDO $pdo): ?array
{
    $stmt = $pdo->query('SELECT * FROM kontak_admin ORDER BY id ASC LIMIT 1');
    return $stmt->fetch() ?: null;
}

function berkasWajibDaftarUlang(): array
{
    return [
        'Kartu identitas asli (KTP / Kartu Pelajar / Kartu Mahasiswa)',
        'Kartu Keluarga (KK) asli atau fotokopi',
        'Bukti pendaftaran beasiswa (kode pendaftaran tercetak)',
        'Dokumen kelulusan beasiswa (dicetak atau ditampilkan)',
        'Fotokopi rapor / transkrip nilai terbaru (dilegalisir)',
        'Pas foto terbaru (2 lembar, ukuran 3×4 dan 4×6)',
        'Berkas pendukung tambahan sesuai ketentuan beasiswa',
    ];
}

function statusLabel(string $status): string
{
    $labels = [
        'Terdaftar'             => 'Terdaftar',
        'Diproses'              => 'Sedang Diproses',
        'Dicek'                 => 'Sedang Dicek',
        'Lulus'                 => 'Lulus Seleksi',
        'Tidak Lulus'           => 'Tidak Lulus',
        'Menunggu Daftar Ulang' => 'Menunggu Daftar Ulang',
        'Sudah Daftar Ulang'    => 'Sudah Daftar Ulang',
        'Tidak Daftar Ulang'    => 'Tidak Daftar Ulang',
    ];
    return $labels[$status] ?? $status;
}

function kategoriBadgeClass(string $kategori): string
{
    return $kategori === 'Non Akademik'
        ? 'bg-fuchsia-50 text-fuchsia-700 ring-fuchsia-200'
        : 'bg-blue-50 text-blue-700 ring-blue-200';
}

function daysUntilDeadline(string $deadline): int
{
    $today = new DateTimeImmutable('today');
    $end = new DateTimeImmutable($deadline . ' 00:00:00');
    return (int) $today->diff($end)->format('%r%a');
}

function isDeadlineOpen(string $deadline): bool
{
    return strtotime($deadline . ' 23:59:59') >= time();
}

function isRegistrationStarted(?string $tanggalMulai): bool
{
    if (!$tanggalMulai) {
        return true;
    }
    return strtotime($tanggalMulai . ' 00:00:00') <= time();
}

function isRegistrationOpen(?string $tanggalMulai, string $deadline): bool
{
    return isRegistrationStarted($tanggalMulai) && isDeadlineOpen($deadline);
}

function registrationStatusText(array $beasiswa): string
{
    $mulai = (string) ($beasiswa['tanggal_mulai'] ?? '');
    $deadline = (string) ($beasiswa['deadline'] ?? '');
    if ($deadline === '') {
        return 'Belum ada jadwal';
    }
    if ($mulai !== '' && !isRegistrationStarted($mulai)) {
        return 'Segera dibuka';
    }
    if (!isDeadlineOpen($deadline)) {
        return 'Ditutup';
    }
    $days = daysUntilDeadline($deadline);
    if ($days <= 7) {
        return 'Hampir tutup';
    }
    return 'Dibuka';
}

function registrationStatusClass(array $beasiswa): string
{
    $status = registrationStatusText($beasiswa);
    return match ($status) {
        'Dibuka' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Hampir tutup' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'Segera dibuka' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'Ditutup' => 'bg-rose-50 text-rose-700 ring-rose-200',
        default => 'bg-slate-50 text-slate-700 ring-slate-200',
    };
}

function periodePendaftaran(?string $tanggalMulai, ?string $deadline): string
{
    return tanggalIndonesia($tanggalMulai) . ' - ' . tanggalIndonesia($deadline);
}

function deadlineMessage(array $beasiswa): string
{
    $deadline = (string) ($beasiswa['deadline'] ?? '');
    $mulai = (string) ($beasiswa['tanggal_mulai'] ?? '');
    if ($deadline === '') {
        return 'Jadwal belum ditentukan.';
    }
    if ($mulai !== '' && !isRegistrationStarted($mulai)) {
        return 'Pendaftaran mulai ' . tanggalIndonesia($mulai) . '.';
    }
    if (!isDeadlineOpen($deadline)) {
        return 'Pendaftaran sudah ditutup pada ' . tanggalIndonesia($deadline) . '.';
    }
    $days = daysUntilDeadline($deadline);
    if ($days === 0) {
        return 'Pendaftaran ditutup hari ini.';
    }
    if ($days <= 7) {
        return 'Hampir tutup, tersisa ' . $days . ' hari lagi.';
    }
    return 'Pendaftaran masih dibuka sampai ' . tanggalIndonesia($deadline) . '.';
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $first = isset($parts[0]) ? strtoupper(substr($parts[0], 0, 1)) : 'U';
    $second = isset($parts[1]) ? strtoupper(substr($parts[1], 0, 1)) : '';
    return $first . $second;
}

function beasiswaGradientStyle(int $id): string
{
    $palettes = [
        ['#0f172a', '#2563eb', '#38bdf8'],
        ['#1e1b4b', '#7c3aed', '#22d3ee'],
        ['#0f766e', '#14b8a6', '#84cc16'],
        ['#701a75', '#db2777', '#fb7185'],
        ['#7c2d12', '#ea580c', '#facc15'],
        ['#172554', '#4f46e5', '#a855f7'],
    ];
    $set = $palettes[$id % count($palettes)];
    return 'background: radial-gradient(circle at 18% 18%, rgba(255,255,255,.34), transparent 25%), radial-gradient(circle at 92% 18%, rgba(255,255,255,.18), transparent 28%), linear-gradient(135deg, ' . $set[0] . ', ' . $set[1] . ' 52%, ' . $set[2] . ');';
}

function ensureUploadDirectory(): string
{
    $directory = ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads';
    if (!is_dir($directory)) {
        if (!mkdir($directory, 0777, true) && !is_dir($directory)) {
            throw new RuntimeException('Folder uploads gagal dibuat. Periksa permission folder proyek.');
        }
    }
    return $directory;
}

function handleUpload(?array $file, string $prefix = 'berkas'): ?string
{
    if (!$file || !isset($file['error']) || is_array($file['error'])) {
        return null;
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload berkas gagal. Kode error: ' . (int) $file['error']);
    }
    if ((int) $file['size'] > MAX_UPLOAD_SIZE) {
        throw new RuntimeException('Ukuran tiap berkas maksimal 5 MB.');
    }

    $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_UPLOAD_EXTENSIONS, true)) {
        throw new RuntimeException('Format berkas harus PDF, JPG, JPEG, PNG, DOC, atau DOCX.');
    }

    $prefix = preg_replace('/[^a-zA-Z0-9_]/', '_', $prefix) ?: 'berkas';
    $safeName = strtolower($prefix) . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $extension;
    $destination = ensureUploadDirectory() . DIRECTORY_SEPARATOR . $safeName;
    if (!move_uploaded_file((string) $file['tmp_name'], $destination)) {
        throw new RuntimeException('Berkas gagal dipindahkan ke folder uploads.');
    }
    return 'uploads/' . $safeName;
}

function uploadedFileAt(array $files, int $index): ?array
{
    if (!isset($files['name'][$index])) {
        return null;
    }
    return [
        'name' => $files['name'][$index] ?? '',
        'type' => $files['type'][$index] ?? '',
        'tmp_name' => $files['tmp_name'][$index] ?? '',
        'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE,
        'size' => $files['size'][$index] ?? 0,
    ];
}

function cleanRequirementName(string $line): string
{
    $line = trim($line);
    $line = (string) preg_replace('/^[-*\d\.)\s]+/', '', $line);
    return trim($line);
}

function defaultBerkasPersyaratan(string $kategori): array
{
    if ($kategori === 'Non Akademik') {
        return [
            'Kartu Tanda Mahasiswa (KTM)',
            'Sertifikat atau portofolio prestasi non akademik',
            'Surat keterangan aktif organisasi/UKM/komunitas',
            'Dokumentasi kegiatan atau portofolio',
        ];
    }
    return [
        'Kartu Tanda Mahasiswa (KTM)',
        'KHS atau transkrip nilai terbaru',
        'Surat rekomendasi dosen wali',
        'Sertifikat prestasi akademik jika ada',
    ];
}

function requiredBerkasList(?string $text, string $kategori): array
{
    $items = [];
    foreach (preg_split('/\R/', (string) $text) ?: [] as $line) {
        $item = cleanRequirementName($line);
        if ($item !== '') {
            $items[] = $item;
        }
    }
    $items = array_values(array_unique($items));
    return $items ?: defaultBerkasPersyaratan($kategori);
}

function generateRegistrationCode(PDO $pdo): string
{
    for ($i = 0; $i < 20; $i++) {
        $code = 'BSW-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM pendaftar WHERE kode_pendaftaran = ?');
        $stmt->execute([$code]);
        if ((int) $stmt->fetchColumn() === 0) {
            return $code;
        }
    }
    throw new RuntimeException('Gagal membuat kode pendaftaran unik. Silakan coba lagi.');
}

function fetchPendaftarBerkas(PDO $pdo, int $pendaftarId): array
{
    $stmt = $pdo->prepare('SELECT * FROM pendaftar_berkas WHERE pendaftar_id = ? ORDER BY id ASC');
    $stmt->execute([$pendaftarId]);
    return $stmt->fetchAll();
}

function fetchBerkasMap(PDO $pdo, array $pendaftarIds): array
{
    $ids = array_values(array_filter(array_map('intval', $pendaftarIds)));
    if (!$ids) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare('SELECT * FROM pendaftar_berkas WHERE pendaftar_id IN (' . $placeholders . ') ORDER BY id ASC');
    $stmt->execute($ids);
    $map = [];
    foreach ($stmt->fetchAll() as $row) {
        $map[(int) $row['pendaftar_id']][] = $row;
    }
    return $map;
}

function renderFlashMessage(): void
{
    $flash = getFlash();
    if (!$flash) {
        return;
    }
    $type = (string) ($flash['type'] ?? 'success');
    $message = (string) ($flash['message'] ?? '');
    $class = $type === 'error'
        ? 'border-rose-200 bg-rose-50 text-rose-800 shadow-rose-100'
        : 'border-emerald-200 bg-emerald-50 text-emerald-800 shadow-emerald-100';
    ?>
    <div class="fixed left-4 right-4 top-4 z-[80] mx-auto max-w-3xl rounded-3xl border px-5 py-4 text-sm font-black shadow-2xl backdrop-blur <?php echo e($class); ?>" data-flash>
        <?php echo e($message); ?>
    </div>
    <?php
}

function renderDbError(string $message): void
{
    ?>
    <section class="mx-auto mt-8 max-w-4xl rounded-[2rem] bg-white p-8 shadow-2xl shadow-slate-200 ring-1 ring-slate-200">
        <p class="text-sm font-black uppercase tracking-[0.25em] text-rose-600">Database belum tersambung</p>
        <h1 class="mt-3 text-3xl font-black text-slate-950">Aplikasi belum bisa membaca database.</h1>
        <p class="mt-4 leading-7 text-slate-600">
            Pastikan MySQL di XAMPP sudah menyala, lalu import ulang file <b>database.sql</b> ke phpMyAdmin.
            Nama database yang dipakai adalah <b>db_beasiswa</b>.
        </p>
        <div class="mt-6 rounded-3xl bg-slate-950 p-5 text-slate-100">
            <p class="font-bold">Detail error:</p>
            <pre class="mt-3 whitespace-pre-wrap text-xs leading-6"><?php echo e($message); ?></pre>
        </div>
    </section>
    <?php
}

function renderPublicNav(string $active = 'home'): void
{
    $nav = [
        'home'    => ['Beranda',  url('index.php')],
        'beasiswa' => ['Beasiswa', url('beasiswa/index.php')],
        'kontak'  => ['Kontak',   url('index.php') . '#kontak'],
    ];
    ?>
    <header class="mx-auto mb-8 max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <nav class="glass-nav flex items-center justify-between rounded-[2rem] border border-slate-200 bg-white px-5 py-4 shadow-2xl shadow-blue-100/70">
            <a href="<?php echo e(url('index.php')); ?>" class="flex items-center gap-3">
                <span class="brand-mark grid h-12 w-12 place-items-center rounded-2xl text-sm font-black text-white shadow-xl shadow-blue-200">SS</span>
                <span>
                    <span class="block text-base font-black leading-5 text-slate-950">Smart Scholarship</span>
                    <span class="block text-xs font-semibold text-slate-500">Akademik & Non Akademik</span>
                </span>
            </a>
            <button type="button" data-menu-button class="rounded-2xl bg-blue-50 px-4 py-2 text-sm font-black text-blue-700 lg:hidden">Menu</button>
            <div data-menu class="hidden absolute left-4 right-4 top-24 z-50 rounded-3xl border border-slate-200 bg-white p-4 shadow-2xl lg:static lg:block lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none">
                <div class="flex flex-col gap-2 lg:flex-row lg:items-center">
                    <?php foreach ($nav as $key => $item): ?>
                        <a href="<?php echo e($item[1]); ?>" class="rounded-2xl px-4 py-2 text-sm font-black transition <?php echo $active === $key ? 'bg-blue-600 text-white shadow-lg shadow-blue-100' : 'text-slate-600 hover:bg-blue-50 hover:text-blue-700'; ?>"><?php echo e($item[0]); ?></a>
                    <?php endforeach; ?>
                    <?php if (isAdmin()): ?>
                        <a href="<?php echo e(url('admin/dashboard.php')); ?>" class="rounded-2xl bg-slate-950 px-4 py-2 text-sm font-black text-white">Admin Panel</a>
                    <?php elseif (isUser()): ?>
                        <a href="<?php echo e(url('user/dashboard.php')); ?>" class="rounded-2xl bg-slate-950 px-4 py-2 text-sm font-black text-white">Dashboard</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>
    <?php
}

function renderBeasiswaBanner(array $beasiswa, string $height = 'h-44'): void
{
    ?>
    <div class="relative <?php echo e($height); ?> overflow-hidden rounded-[1.6rem] text-white" style="<?php echo e(beasiswaGradientStyle((int) $beasiswa['id'])); ?>">
        <div class="hero-pattern absolute inset-0 opacity-30"></div>
        <div class="absolute -right-12 -top-12 h-40 w-40 rounded-full bg-white/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-10 -bottom-10 h-32 w-32 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>

        <div class="relative flex h-full flex-col justify-between p-5">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/20 text-sm font-black text-white backdrop-blur border border-white/20">
                        SS
                    </div>
                    <p class="truncate text-xs font-bold text-white/80 max-w-[140px]">Smart Scholarship</p>
                </div>
                <span class="shrink-0 rounded-full bg-white/20 px-2.5 py-1 text-[10px] font-black backdrop-blur border border-white/15"><?php echo e($beasiswa['kategori']); ?></span>
            </div>

            <div class="flex-1 flex flex-col justify-end pt-3">
                <p class="mb-1 text-[9px] font-black uppercase tracking-[0.3em] text-white/60"><?php echo e($beasiswa['jalur']); ?></p>
                <h3 class="beasiswa-banner-title font-black leading-snug text-white"><?php echo e($beasiswa['nama']); ?></h3>
            </div>
        </div>
    </div>
    <?php
}

function renderBeasiswaCard(array $beasiswa): void
{
    $keyword = strtolower(implode(' ', [
        $beasiswa['nama'] ?? '', $beasiswa['penyelenggara'] ?? '', $beasiswa['kategori'] ?? '', $beasiswa['jalur'] ?? '',
        $beasiswa['target_penerima'] ?? '', $beasiswa['deskripsi'] ?? '', $beasiswa['persyaratan_berkas'] ?? ''
    ]));
    $open = isRegistrationOpen($beasiswa['tanggal_mulai'] ?? null, (string) $beasiswa['deadline']);
    ?>
    <article class="card-zoom beasiswa-card group flex h-full flex-col rounded-[2rem] border border-slate-200 bg-white p-3.5 shadow-xl shadow-slate-200/70" data-card data-keyword="<?php echo e($keyword); ?>">
        <?php renderBeasiswaBanner($beasiswa, 'h-44'); ?>
        <div class="flex flex-1 flex-col px-1.5 pt-4 pb-1">
            <div class="min-w-0">
                <h3 class="line-clamp-2 text-[1.05rem] font-black leading-snug text-slate-950"><?php echo e($beasiswa['nama']); ?></h3>
                <p class="mt-1 text-xs font-semibold text-slate-400"><?php echo e($beasiswa['penyelenggara']); ?></p>
            </div>
            <p class="line-clamp-2 mt-2.5 text-sm leading-6 text-slate-500"><?php echo e($beasiswa['deskripsi']); ?></p>
            <div class="mt-3 grid gap-1.5 text-xs font-semibold text-slate-600">
                <span class="flex items-center gap-1.5 rounded-xl bg-slate-50 px-3 py-1.5 ring-1 ring-slate-100">
                    <span class="text-slate-400">Jalur</span> <?php echo e($beasiswa['jalur']); ?>
                </span>
                <span class="flex items-center gap-1.5 rounded-xl bg-slate-50 px-3 py-1.5 ring-1 ring-slate-100">
                    <span class="text-slate-400">Periode</span> <?php echo e(periodePendaftaran($beasiswa['tanggal_mulai'] ?? null, $beasiswa['deadline'])); ?>
                </span>
                <span class="rounded-xl px-3 py-1.5 ring-1 <?php echo e(registrationStatusClass($beasiswa)); ?>"><?php echo e(deadlineMessage($beasiswa)); ?></span>
            </div>
            <div class="mt-auto flex items-center gap-2 pt-4">
                <a href="<?php echo e(url('beasiswa/detail.php?id=' . (int) $beasiswa['id'])); ?>" class="flex-1 rounded-2xl bg-blue-600 px-4 py-2.5 text-center text-sm font-black text-white shadow-md shadow-blue-100 transition group-hover:bg-blue-700">Lihat Detail</a>
                <?php if ($open): ?>
                    <a href="<?php echo e(url('beasiswa/daftar.php?id=' . (int) $beasiswa['id'])); ?>" class="rounded-2xl bg-slate-950 px-4 py-2.5 text-sm font-black text-white">Daftar</a>
                <?php else: ?>
                    <span class="rounded-2xl bg-slate-100 px-4 py-2.5 text-sm font-black text-slate-400">Tutup</span>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php
}

function inputValue(string $name, ?array $source = null, string $default = ''): string
{
    if ($source !== null && array_key_exists($name, $source)) {
        return e($source[$name] ?? '');
    }
    return e($_POST[$name] ?? $default);
}

function cleanBeasiswaInput(): array
{
    $fields = ['nama', 'penyelenggara', 'kategori', 'jalur', 'target_penerima', 'deskripsi', 'tentang', 'persyaratan', 'persyaratan_berkas', 'benefit'];
    $data = [];
    foreach ($fields as $field) {
        $data[$field] = trim((string) ($_POST[$field] ?? ''));
    }
    $data['kuota'] = (int) ($_POST['kuota'] ?? 0);
    $data['nominal'] = (float) ($_POST['nominal'] ?? 0);
    $data['tanggal_mulai'] = trim((string) ($_POST['tanggal_mulai'] ?? ''));
    $data['deadline'] = trim((string) ($_POST['deadline'] ?? ''));
    $data['status'] = trim((string) ($_POST['status'] ?? 'aktif'));

    foreach (['nama', 'penyelenggara', 'kategori', 'jalur', 'target_penerima', 'deskripsi', 'tentang', 'persyaratan', 'persyaratan_berkas', 'benefit', 'tanggal_mulai', 'deadline'] as $required) {
        if ($data[$required] === '') {
            throw new RuntimeException('Field ' . str_replace('_', ' ', $required) . ' wajib diisi.');
        }
    }
    if (!in_array($data['kategori'], allowedKategori(), true)) {
        throw new RuntimeException('Kategori beasiswa hanya boleh Akademik atau Non Akademik.');
    }
    if (!validDate($data['tanggal_mulai']) || !validDate($data['deadline'])) {
        throw new RuntimeException('Tanggal pendaftaran tidak valid.');
    }
    if (strtotime($data['tanggal_mulai']) > strtotime($data['deadline'])) {
        throw new RuntimeException('Tanggal mulai tidak boleh melebihi tanggal tutup.');
    }
    if (!in_array($data['status'], ['aktif', 'nonaktif'], true)) {
        throw new RuntimeException('Status beasiswa tidak valid.');
    }
    if ($data['kuota'] < 0 || $data['nominal'] < 0) {
        throw new RuntimeException('Kuota dan nominal tidak boleh negatif.');
    }
    return $data;
}

function renderBeasiswaFormFields(?array $beasiswa = null): void
{
    $kategori = (string) ($beasiswa['kategori'] ?? ($_POST['kategori'] ?? 'Akademik'));
    $status = (string) ($beasiswa['status'] ?? ($_POST['status'] ?? 'aktif'));
    ?>
    <div class="grid gap-5 md:grid-cols-2">
        <label><span class="label">Nama Beasiswa</span><input class="input-field" name="nama" value="<?php echo inputValue('nama', $beasiswa); ?>" required></label>
        <label><span class="label">Penyelenggara</span><input class="input-field" name="penyelenggara" value="<?php echo inputValue('penyelenggara', $beasiswa); ?>" required></label>
        <label><span class="label">Kategori</span><select class="input-field" name="kategori" required><?php foreach(allowedKategori() as $option): ?><option value="<?php echo e($option); ?>" <?php echo $kategori === $option ? 'selected' : ''; ?>><?php echo e($option); ?></option><?php endforeach; ?></select></label>
        <label><span class="label">Jalur/Subkategori</span><input class="input-field" name="jalur" value="<?php echo inputValue('jalur', $beasiswa); ?>" required></label>
        <label><span class="label">Target Penerima</span><input class="input-field" name="target_penerima" value="<?php echo inputValue('target_penerima', $beasiswa); ?>" required></label>
        <label><span class="label">Tanggal Mulai Pendaftaran</span><input class="input-field" type="date" name="tanggal_mulai" value="<?php echo inputValue('tanggal_mulai', $beasiswa); ?>" required></label>
        <label><span class="label">Tanggal Tutup Pendaftaran</span><input class="input-field" type="date" name="deadline" value="<?php echo inputValue('deadline', $beasiswa); ?>" required></label>
        <label><span class="label">Kuota</span><input class="input-field" type="number" min="0" name="kuota" value="<?php echo inputValue('kuota', $beasiswa, '0'); ?>" required></label>
        <label><span class="label">Nominal Bantuan</span><input class="input-field" type="number" min="0" name="nominal" value="<?php echo inputValue('nominal', $beasiswa, '0'); ?>" required></label>
        <label><span class="label">Status</span><select class="input-field" name="status"><option value="aktif" <?php echo $status === 'aktif' ? 'selected' : ''; ?>>Aktif</option><option value="nonaktif" <?php echo $status === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option></select></label>
    </div>
    <div class="mt-5 grid gap-5">
        <label><span class="label">Deskripsi Singkat</span><textarea class="input-field min-h-28" name="deskripsi" required><?php echo inputValue('deskripsi', $beasiswa); ?></textarea></label>
        <label><span class="label">Tentang Beasiswa</span><textarea class="input-field min-h-28" name="tentang" required><?php echo inputValue('tentang', $beasiswa); ?></textarea></label>
        <label><span class="label">Persyaratan</span><textarea class="input-field min-h-32" name="persyaratan" required><?php echo inputValue('persyaratan', $beasiswa); ?></textarea></label>
        <label><span class="label">Daftar Berkas</span><textarea class="input-field min-h-32" name="persyaratan_berkas" required><?php echo inputValue('persyaratan_berkas', $beasiswa); ?></textarea></label>
        <label><span class="label">Benefit</span><textarea class="input-field min-h-28" name="benefit" required><?php echo inputValue('benefit', $beasiswa); ?></textarea></label>
    </div>
    <?php
}