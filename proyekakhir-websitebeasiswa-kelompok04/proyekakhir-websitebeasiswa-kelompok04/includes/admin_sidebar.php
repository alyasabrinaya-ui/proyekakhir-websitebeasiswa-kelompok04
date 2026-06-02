<?php
$adminActive = $active ?? 'dashboard';
$adminItems = [
    'dashboard' => ['Dashboard', url('admin/dashboard.php')],
    'beasiswa' => ['Data Beasiswa', url('admin/data_beasiswa.php')],
    'pendaftar' => ['Data Pendaftar', url('admin/data_pendaftar.php')],
    'user' => ['Data User', url('admin/data_user.php')],
    'komentar' => ['Komentar User', url('admin/komentar_user.php')],
    'kontak' => ['Kontak Admin', url('admin/kontak_admin.php')],
];
?>
<aside class="sticky top-6 flex h-fit w-64 shrink-0 flex-col justify-between rounded-[2.3rem] bg-slate-950 p-4 text-white shadow-2xl shadow-slate-300">
    <div>
        <a href="<?php echo e(url('admin/dashboard.php')); ?>" class="flex items-center gap-3 px-2 py-3">
            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-blue-600 text-sm font-black text-white">AP</span>
            <span>
                <span class="block font-black">Panel Admin</span>
                <span class="block text-xs text-slate-400">Kelola Beasiswa</span>
            </span>
        </a>
        <nav class="mt-6 space-y-2">
            <?php foreach ($adminItems as $key => $item): ?>
                <a class="admin-link <?php echo $adminActive === $key ? 'active' : ''; ?>" href="<?php echo e($item[1]); ?>">
                    <span class="h-2 w-2 rounded-full bg-current opacity-70"></span><?php echo e($item[0]); ?>
                </a>
            <?php endforeach; ?>
            <a class="admin-link" href="<?php echo e(url('auth/logout.php?role=admin')); ?>"><span class="h-2 w-2 rounded-full bg-current opacity-70"></span>Logout</a>
        </nav>
    </div>
    <div class="rounded-3xl bg-white/5 p-4 ring-1 ring-white/10">
        <p class="text-sm font-black">Admin</p>
        <p class="text-xs text-slate-400">Admin</p>
    </div>
</aside>
