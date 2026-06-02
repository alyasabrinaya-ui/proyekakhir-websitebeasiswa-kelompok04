<?php
require_once __DIR__ . '/../includes/init.php';
if (isAdmin()) { redirect(url('admin/dashboard.php')); }
if (isUser()) { redirect(url('user/dashboard.php')); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $pdo = db();
        $identity = trim((string) ($_POST['identity'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($identity === '' || $password === '') {
            throw new RuntimeException('Masukkan email dan password untuk melanjutkan.');
        }

        $stmt = $pdo->prepare('SELECT * FROM admin WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$identity, $identity]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            unset($_SESSION['user_id'], $_SESSION['user_name']);
            $_SESSION['admin_login'] = true;
            $_SESSION['admin_name'] = 'Admin';
            flash('success', 'Login berhasil. Selamat datang.');
            redirect(url('admin/dashboard.php'));
        }

        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$identity]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            unset($_SESSION['admin_login'], $_SESSION['admin_name']);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['nama_lengkap'];
            flash('success', 'Login berhasil. Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
            redirect(url('user/dashboard.php'));
        }

        throw new RuntimeException('Email atau password salah. Silakan coba lagi.');
    } catch (Throwable $error) {
        flash('error', $error->getMessage());
        redirect(url('auth/login.php'));
    }
}

$pageTitle = 'Masuk Akun'; $active = 'login'; $layout = 'auth';
require ROOT_PATH . '/includes/header.php';
?>
<section class="mx-auto grid min-h-[78vh] max-w-6xl place-items-center px-4">
    <div class="grid w-full overflow-hidden rounded-[2.75rem] border border-white/70 bg-white/95 shadow-2xl shadow-blue-100 ring-1 ring-slate-100 backdrop-blur lg:grid-cols-[1.05fr_.95fr]">
        <div class="hero-card relative hidden p-10 text-white lg:block">
            <div class="smart-grid absolute inset-0 opacity-35"></div>
            <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full bg-white/20 blur-3xl"></div>
            <div class="relative flex h-full flex-col justify-between">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.28em] text-blue-100">Smart Scholarship</p>
                    <h2 class="mt-4 text-4xl font-black leading-tight">Masuk ke Akun Beasiswamu</h2>
                    <p class="mt-5 max-w-md leading-8 text-blue-50">Gunakan akun yang sudah terdaftar untuk melihat informasi beasiswa lainnya.</p>
                </div>
               
            </div>
        </div>
        <div class="p-8 sm:p-12">
            <a class="mb-6 inline-flex rounded-2xl bg-slate-100 px-4 py-2 text-sm font-black text-slate-700" href="<?php echo e(url('index.php')); ?>">← Kembali ke Beranda</a>
            <p class="text-sm font-black uppercase tracking-[0.25em] text-blue-600">Masuk Akun</p>
            <h1 class="mt-3 text-4xl font-black text-slate-950">Masuk ke Akun Beasiswamu</h1>
            <p class="mt-3 leading-7 text-slate-500">Gunakan akun yang sudah terdaftar untuk melihat informasi beasiswa lainnya.</p>
            <form method="post" class="mt-8 space-y-5" autocomplete="off">
                <?php echo csrfField(); ?>
                <label class="block">
                    <span class="label">Email</span>
                    <input class="input-field" name="identity" type="email" placeholder="Masukkan email terdaftar" autocomplete="off" required>
                </label>
                <label class="block">
                    <span class="label">Password</span>
                    <div class="pw-wrap">
                        <input class="input-field" type="password" name="password" id="pw-login" placeholder="Masukkan password" autocomplete="new-password" required>
                        <button type="button" class="pw-toggle" onclick="togglePw('pw-login', this)" aria-label="Tampilkan/Sembunyikan password">
                            <svg id="eye-login-show" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg id="eye-login-hide" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </label>
                <button class="w-full rounded-2xl bg-blue-600 px-5 py-4 font-black text-white shadow-lg shadow-blue-100 transition hover:bg-blue-700">Masuk</button>
            </form>
            <div class="mt-6 rounded-3xl bg-slate-50 p-5 text-center ring-1 ring-slate-100">
                <p class="text-sm font-semibold text-slate-600">Belum punya akun?</p>
                <a class="mt-3 inline-flex rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white" href="<?php echo e(url('auth/register_user.php')); ?>">Daftar Sekarang</a>
            </div>
        </div>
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
// Pastikan form kosong saat halaman dimuat (hindari browser autofill)
window.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[autocomplete="off"], input[autocomplete="new-password"]').forEach(function(el) {
        el.value = '';
    });
});
</script>

