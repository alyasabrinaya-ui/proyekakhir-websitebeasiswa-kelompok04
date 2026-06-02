<?php
require_once __DIR__ . '/../includes/init.php';
requireUser();
$pdo = requireDatabase('Profile User', 'profile');
$user = currentUser($pdo);
$pageTitle = 'Profil Saya'; $active = 'profile'; $layout = 'user';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto flex max-w-7xl flex-row gap-6 px-4 py-6 sm:px-6 lg:px-8">
    <?php require ROOT_PATH . '/includes/user_sidebar.php'; ?>
    <div class="min-w-0 flex-1 rounded-[2.5rem] bg-white/80 p-6 shadow-2xl shadow-blue-100 ring-1 ring-white backdrop-blur sm:p-8">
        <h1 class="text-3xl font-black text-slate-950">Profil Saya</h1>
        <p class="mt-2 text-slate-500">Lengkapi data kampus agar form pendaftaran beasiswa bisa terisi lebih cepat.</p>
        <form method="post" action="<?php echo e(url('user/update_profile.php')); ?>" class="mt-8 grid gap-5 md:grid-cols-2">
            <?php echo csrfField(); ?>
            <label>
                <span class="label">Nama Lengkap</span>
                <input class="input-field" name="nama_lengkap" value="<?php echo e($user['nama_lengkap']); ?>" required>
            </label>
            <label>
                <span class="label">Email</span>
                <input class="input-field" type="email" name="email" value="<?php echo e($user['email']); ?>" placeholder="Masukkan email Anda" required>
            </label>
            <label>
                <span class="label">Nomor HP</span>
                <input class="input-field" name="no_hp" value="<?php echo e($user['no_hp']); ?>" required>
            </label>
            <label>
                <span class="label">Status</span>
                <input class="input-field" value="Mahasiswa" disabled>
                <input type="hidden" name="status_user" value="Mahasiswa">
            </label>
            <label>
                <span class="label">Asal Kampus</span>
                <input class="input-field" name="asal_perguruan" value="<?php echo e($user['asal_perguruan']); ?>" placeholder="Nama universitas/institusi">
            </label>
            <label>
                <span class="label">Jurusan / Program Studi</span>
                <input class="input-field" name="jurusan" value="<?php echo e($user['jurusan']); ?>" placeholder="Contoh: Teknik Informatika">
            </label>
            <label class="md:col-span-2">
                <span class="label">Tanggal Lahir</span>
                <input class="input-field" type="date" name="tanggal_lahir" value="<?php echo e($user['tanggal_lahir'] ?? ''); ?>">
            </label>
            <div class="md:col-span-2">
                <button class="rounded-2xl bg-blue-600 px-6 py-3 font-black text-white shadow-lg shadow-blue-100 transition hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</section>
<?php require ROOT_PATH . '/includes/footer.php'; ?>
