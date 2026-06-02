<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
$pdo = requireDatabase('Data User', 'user');
$users = $pdo->query('SELECT u.*, (SELECT COUNT(*) FROM pendaftar p WHERE p.user_id=u.id) AS total_daftar, (SELECT COUNT(*) FROM komentar k WHERE k.user_id=u.id) AS total_komentar FROM users u ORDER BY u.created_at DESC')->fetchAll();
$pageTitle = 'Data User'; $active = 'user'; $layout = 'admin';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-7xl flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/admin_sidebar.php'; ?>
    <div class="min-w-0 flex-1 rounded-[2.5rem] bg-white/80 p-6 shadow-2xl shadow-slate-200 ring-1 ring-white backdrop-blur sm:p-8">
        <h1 class="text-3xl font-black text-slate-950">Data User</h1>
        <p class="mt-2 text-slate-500">Semua user terdaftar sebagai mahasiswa. Jalur dapat diperbarui setelah login.</p>
        <div class="mt-6 overflow-auto rounded-[1.5rem] border border-slate-100 bg-white">
            <table class="min-w-[980px] w-full text-left text-sm"><thead class="bg-blue-50 text-xs font-black uppercase text-blue-800"><tr><th class="px-4 py-4">No</th><th class="px-4 py-4">Nama</th><th class="px-4 py-4">Email</th><th class="px-4 py-4">Status</th><th class="px-4 py-4">Jalur Pilihan</th><th class="px-4 py-4">Daftar</th><th class="px-4 py-4">Komentar</th></tr></thead><tbody class="divide-y divide-slate-100">
            <?php foreach($users as $i => $u): ?><tr class="hover:bg-slate-50"><td class="px-4 py-4"><?php echo e($i+1); ?></td><td class="px-4 py-4 font-black text-slate-950"><?php echo e($u['nama_lengkap']); ?></td><td class="px-4 py-4 text-slate-600"><?php echo e($u['email']); ?></td><td class="px-4 py-4">Mahasiswa</td><td class="px-4 py-4"><span class="rounded-full px-3 py-1 text-xs font-black ring-1 <?php echo e(kategoriBadgeClass($u['jalur_beasiswa'])); ?>"><?php echo e($u['jalur_beasiswa']); ?></span></td><td class="px-4 py-4"><?php echo e($u['total_daftar']); ?></td><td class="px-4 py-4"><?php echo e($u['total_komentar']); ?></td></tr><?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
</section>

