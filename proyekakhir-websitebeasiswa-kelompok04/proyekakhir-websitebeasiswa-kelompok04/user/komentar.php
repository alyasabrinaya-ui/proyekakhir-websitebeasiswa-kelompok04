<?php
require_once __DIR__ . '/../includes/init.php';
requireUser();
$pdo = requireDatabase('Komentar User', 'komentar');
$user = currentUser($pdo);
$beasiswaList = $pdo->query('SELECT id, nama FROM beasiswa WHERE status = "aktif" ORDER BY nama ASC')->fetchAll();
$stmt = $pdo->prepare('SELECT k.*, b.nama AS nama_beasiswa FROM komentar k JOIN beasiswa b ON b.id=k.beasiswa_id WHERE k.user_id=? ORDER BY k.created_at DESC');
$stmt->execute([(int) $user['id']]);
$komentarList = $stmt->fetchAll();
$pageTitle = 'Komentar User'; $active = 'komentar'; $layout = 'user';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-7xl flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/user_sidebar.php'; ?>
    <div class="min-w-0 flex-1 rounded-[2rem] bg-white/80 p-6 shadow-2xl shadow-blue-100 ring-1 ring-white backdrop-blur sm:p-8">
        <h1 class="text-3xl font-black text-slate-950">Komentar Beasiswa</h1>
        <p class="mt-2 text-slate-500">Berikan catatan atau pengalamanmu tentang beasiswa.</p>
        <div class="mt-8 grid gap-6 lg:grid-cols-[1.2fr_.8fr]">
            <form method="post" action="<?php echo e(url('user/proses_komentar.php')); ?>" class="rounded-[1.5rem] bg-white p-6 shadow-lg shadow-slate-100 ring-1 ring-slate-100">
                <?php echo csrfField(); ?>
                <label><span class="label">Pilih Beasiswa</span><select class="input-field" name="beasiswa_id" required><?php foreach($beasiswaList as $b): ?><option value="<?php echo e($b['id']); ?>"><?php echo e($b['nama']); ?></option><?php endforeach; ?></select></label>
                <label class="mt-5 block"><span class="label">Komentar / Catatan</span><textarea class="input-field min-h-36" name="isi_komentar" required></textarea></label>
                <button class="mt-5 rounded-2xl bg-blue-600 px-6 py-3 font-black text-white">Kirim Komentar</button>
            </form>
            <div class="rounded-[1.5rem] bg-white p-6 shadow-lg shadow-slate-100 ring-1 ring-slate-100">
                <h2 class="font-black text-slate-950">Komentar Saya</h2>
                <div class="mt-4 space-y-4">
                    <?php if (!$komentarList): ?><p class="text-sm text-slate-500">Belum ada komentar.</p><?php endif; ?>
                    <?php foreach($komentarList as $k): ?><div class="rounded-2xl bg-slate-50 p-4"><p class="font-black text-slate-950"><?php echo e($k['nama_beasiswa']); ?></p><p class="mt-2 text-sm leading-6 text-slate-600"><?php echo e($k['isi_komentar']); ?></p><p class="mt-2 text-xs font-bold text-slate-400"><?php echo e(tanggalIndonesia($k['created_at'])); ?></p></div><?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require ROOT_PATH . '/includes/footer.php'; ?>
