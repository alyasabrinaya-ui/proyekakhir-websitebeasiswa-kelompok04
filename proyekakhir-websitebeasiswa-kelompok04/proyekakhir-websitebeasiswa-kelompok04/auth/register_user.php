<?php
require_once __DIR__ . '/../includes/init.php';
if (isUser()) { redirect(url('user/dashboard.php')); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $pdo = db();
        $nama = trim((string) ($_POST['nama_lengkap'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $noHp = trim((string) ($_POST['no_hp'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($nama === '' || $email === '' || $noHp === '' || $password === '') {
            throw new RuntimeException('Nama lengkap, email, nomor HP, dan password wajib diisi.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Format email tidak valid.');
        }
        if (strlen($password) < 6) {
            throw new RuntimeException('Password minimal 6 karakter.');
        }

        // Validasi email duplikat
        $check = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
        $check->execute([$email]);
        if ((int) $check->fetchColumn() > 0) {
            throw new RuntimeException('Email sudah terdaftar. Silakan gunakan email lain atau login.');
        }

        // Validasi nomor HP duplikat
        $checkHp = $pdo->prepare('SELECT COUNT(*) FROM users WHERE no_hp = ?');
        $checkHp->execute([$noHp]);
        if ((int) $checkHp->fetchColumn() > 0) {
            throw new RuntimeException('Nomor HP sudah terdaftar. Silakan gunakan nomor lain.');
        }

        $stmt = $pdo->prepare('INSERT INTO users (nama_lengkap, email, no_hp, password_hash, status_user, jalur_beasiswa, asal_perguruan, jurusan, minat) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $nama,
            $email,
            $noHp,
            password_hash($password, PASSWORD_DEFAULT),
            'Mahasiswa',
            'Akademik',
            '',
            '',
            '',
        ]);
        flash('success', 'Akun berhasil dibuat. Silakan login untuk melanjutkan.');
        redirect(url('auth/login.php'));
    } catch (Throwable $error) {
        flash('error', $error->getMessage());
        redirect(url('auth/register_user.php'));
    }
}

$pageTitle = 'Daftar Akun'; $layout = 'auth';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto grid min-h-[78vh] max-w-5xl place-items-center px-4">
    <div class="grid w-full overflow-hidden rounded-[2.75rem] border border-white/70 bg-white/95 shadow-2xl shadow-blue-100 ring-1 ring-slate-100 backdrop-blur lg:grid-cols-[.85fr_1.15fr]">
        <div class="hero-card relative p-8 text-white sm:p-10">
            <div class="smart-grid absolute inset-0 opacity-35"></div>
            <div class="absolute -left-16 -bottom-16 h-72 w-72 rounded-full bg-white/20 blur-3xl"></div>
            <div class="relative flex h-full flex-col justify-between gap-8">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.25em] text-blue-100">Buat Akun</p>
                    <h1 class="mt-3 text-4xl font-black leading-tight">Buat akun mahasiswa</h1>
                    <p class="mt-3 leading-7 text-blue-50">Isi data dasar terlebih dahulu. Setelah akun aktif, kamu bisa melengkapi profil dan memilih beasiswa yang sesuai.</p>
                </div>
                <div class="rounded-[2rem] bg-white/15 p-5 backdrop-blur ring-1 ring-white/20">
                    <p class="font-black">Sudah punya akun?</p>
                    <p class="mt-1 text-sm text-blue-50">Masuk dengan email dan password yang sudah kamu daftarkan.</p>
                    <a class="mt-4 inline-flex rounded-2xl bg-white px-5 py-3 text-sm font-black text-blue-700 shadow-xl" href="<?php echo e(url('auth/login.php')); ?>">Masuk Sekarang</a>
                </div>
            </div>
        </div>
        <form method="post" class="grid gap-5 p-8 sm:p-10 md:grid-cols-2">
            <?php echo csrfField(); ?>
            <label class="md:col-span-2">
                <span class="label">Nama Lengkap</span>
                <input class="input-field" name="nama_lengkap" value="<?php echo inputValue('nama_lengkap'); ?>" placeholder="Masukkan nama lengkap Anda" required>
            </label>
            <label class="md:col-span-2">
                <span class="label">Email</span>
                <input class="input-field" type="email" name="email" value="<?php echo inputValue('email'); ?>" placeholder="Masukkan email aktif Anda" required>
            </label>
            <label>
                <span class="label">Nomor HP</span>
                <input class="input-field" name="no_hp" value="<?php echo inputValue('no_hp'); ?>" placeholder="Contoh: 08123456789" required>
            </label>
            <label>
                <span class="label">Password</span>
                <div class="pw-wrap">
                    <input class="input-field" type="password" name="password" id="pw-register" placeholder="Minimal 6 karakter" required>
                    <button type="button" class="pw-toggle" onclick="togglePw('pw-register', this)" aria-label="Tampilkan/Sembunyikan password">
                        <svg id="eye-register-show" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg id="eye-register-hide" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                    </button>
                </div>
            </label>
            <div class="md:col-span-2 rounded-3xl bg-slate-50 p-5 text-sm font-semibold leading-7 text-slate-600 ring-1 ring-slate-100">
                Setelah akun aktif, kamu bisa melengkapi profil dan memilih beasiswa yang sesuai dari dashboard.
            </div>
            <div class="md:col-span-2">
                <button class="w-full rounded-2xl bg-blue-600 px-5 py-4 font-black text-white shadow-lg shadow-blue-100 transition hover:bg-blue-700">Buat Akun</button>
            </div>
        </form>
    </div>
</section>
<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    const showIcon = btn.querySelector('[id$="-show"]');
    const hideIcon = btn.querySelector('[id$="-hide"]');
    if (showIcon) showIcon.style.display = isHidden ? 'none' : '';
    if (hideIcon) hideIcon.style.display = isHidden ? '' : 'none';
}
</script>
