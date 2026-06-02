<?php
$userSidebar = currentUser($pdo);
$userActive = $active ?? 'dashboard';
$items = [
    'dashboard' => ['Dashboard', url('user/dashboard.php')],
    'profile' => ['Profil', url('user/profile.php')],
    'status' => ['Cek Status', url('status/cek_status.php')],
    'komentar' => ['Komentar', url('user/komentar.php')],
];
?>
<aside class="sticky top-6 flex h-[calc(100vh-3rem)] min-h-[640px] w-64 shrink-0 flex-col justify-between rounded-[2.3rem] bg-gradient-to-b from-blue-700 via-indigo-700 to-slate-950 p-4 text-white shadow-2xl shadow-blue-200">
    <div>
        <a href="<?php echo e(url('user/dashboard.php')); ?>" class="flex items-center gap-3 px-2 py-3">
            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white text-sm font-black text-blue-700">SS</span>
            <span>
                <span class="block font-black">Smart Scholarship</span>
                <span class="block text-xs text-white/65">Portal Mahasiswa</span>
            </span>
        </a>
        <nav class="mt-6 space-y-2">
            <?php foreach ($items as $key => $item): ?>
                <a class="sidebar-link <?php echo $userActive === $key ? 'active' : ''; ?>" href="<?php echo e($item[1]); ?>">
                    <span class="h-2 w-2 rounded-full bg-white/70"></span><?php echo e($item[0]); ?>
                </a>
            <?php endforeach; ?>
            <a class="sidebar-link" href="<?php echo e(url('beasiswa/index.php')); ?>"><span class="h-2 w-2 rounded-full bg-white/70"></span>Lihat Beasiswa</a>
            <a class="sidebar-link" href="<?php echo e(url('auth/logout.php?role=user')); ?>"><span class="h-2 w-2 rounded-full bg-white/70"></span>Logout</a>
        </nav>
    </div>
    <div class="rounded-3xl bg-white/10 p-4 ring-1 ring-white/10">
        <div class="flex items-center gap-3">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white font-black text-blue-700"><?php echo e(initials($userSidebar['nama_lengkap'] ?? 'User')); ?></span>
            <div>
                <p class="font-black"><?php echo e($userSidebar['nama_lengkap'] ?? 'User'); ?></p>
                <p class="text-xs text-white/70">Mahasiswa</p>
            </div>
        </div>
    </div>
</aside>
