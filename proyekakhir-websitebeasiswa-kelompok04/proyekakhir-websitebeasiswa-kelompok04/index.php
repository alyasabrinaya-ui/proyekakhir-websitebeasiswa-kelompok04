<?php
require_once __DIR__ . '/includes/init.php';

if (isAdmin()) {
    redirect(url('admin/dashboard.php'));
}
if (isUser()) {
    redirect(url('user/dashboard.php'));
}

$pdo = requireDatabase('Beranda', 'home');
$pageTitle = 'Beranda';
$active = 'home';
$layout = 'public';

$totalBeasiswa    = (int) $pdo->query('SELECT COUNT(*) FROM beasiswa WHERE status = "aktif"')->fetchColumn();
$totalPendaftar   = (int) $pdo->query('SELECT COUNT(*) FROM pendaftar')->fetchColumn();
$totalUser        = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalAkademik    = (int) $pdo->query('SELECT COUNT(*) FROM beasiswa WHERE status = "aktif" AND kategori = "Akademik"')->fetchColumn();
$totalNonAkademik = (int) $pdo->query('SELECT COUNT(*) FROM beasiswa WHERE status = "aktif" AND kategori = "Non Akademik"')->fetchColumn();
$beasiswaList     = $pdo->query('SELECT * FROM beasiswa WHERE status = "aktif" ORDER BY (deadline < CURDATE()) ASC, deadline ASC LIMIT 6')->fetchAll();
$closingSoon      = $pdo->query('SELECT * FROM beasiswa WHERE status = "aktif" AND tanggal_mulai <= CURDATE() AND deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) ORDER BY deadline ASC LIMIT 3')->fetchAll();
$nextOpen         = $pdo->query('SELECT * FROM beasiswa WHERE status = "aktif" AND deadline >= CURDATE() ORDER BY deadline ASC LIMIT 1')->fetch();

require ROOT_PATH . '/includes/header.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');

*, *::before, *::after { box-sizing: border-box; }
body { font-family: 'Poppins', sans-serif !important; }


.lp-hero {
  background: linear-gradient(135deg, #0b1f6b 0%, #1a3fc4 55%, #3b5fe8 100%);
  position: relative; overflow: hidden;
  padding: 3rem 2rem 7rem;
  color: #fff;
  margin-top: 0;
}
.lp-hero-dots {
  position: absolute; inset: 0;
  background-image: radial-gradient(rgba(255,255,255,.1) 1.5px, transparent 1.5px);
  background-size: 26px 26px; pointer-events: none;
}
.lp-hero-blob1 {
  position: absolute; top: -100px; right: -100px;
  width: 500px; height: 500px; border-radius: 50%;
  background: radial-gradient(circle, rgba(255,255,255,.12), transparent 70%);
  pointer-events: none;
}
.lp-hero-blob2 {
  position: absolute; bottom: -120px; left: 10%;
  width: 380px; height: 380px; border-radius: 50%;
  background: radial-gradient(circle, rgba(6,214,199,.18), transparent 70%);
  pointer-events: none;
}
.lp-hero-inner {
  max-width: 1200px; margin: 0 auto;
  display: grid; grid-template-columns: 1.1fr .9fr;
  align-items: center; gap: 3rem;
  position: relative; z-index: 1;
  padding-top: 4rem;
}
@media(max-width:900px){ .lp-hero-inner{ grid-template-columns:1fr; } }

.lp-hero-badge {
  display: inline-flex; align-items: center; gap: .45rem;
  background: rgba(255,255,255,.15);
  border: 1px solid rgba(255,255,255,.28);
  backdrop-filter: blur(8px); border-radius: 999px;
  padding: .55rem 1.4rem; font-size: .95rem; font-weight: 700;
  letter-spacing: .15em; text-transform: uppercase; color: #fff;
}
.lp-hero-badge-dot {
  width: 7px; height: 7px; border-radius: 50%;
  background: #06d6c7; animation: blink 2s infinite;
}
@keyframes blink{ 0%,100%{opacity:1} 50%{opacity:.4} }

.lp-hero h1 {
  font-size: clamp(2rem, 4vw, 3.5rem);
  font-weight: 900; line-height: 1.12; color: #fff; margin: 1rem 0 0;
}
.lp-hero h1 span { color: #06d6c7; }
.lp-hero-desc {
  color: rgba(255,255,255,.82); font-size: 1rem;
  font-weight: 400; line-height: 1.8; margin: 1rem 0 0; max-width: 480px;
}
.lp-hero-actions { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 2rem; }
.lp-btn-white {
  background: #fff; color: #1a3fc4; font-weight: 700; font-size: .88rem;
  padding: .75rem 1.75rem; border-radius: 12px; text-decoration: none; border: none;
  box-shadow: 0 8px 20px rgba(0,0,0,.18); transition: transform .15s, box-shadow .15s;
  display: inline-flex; align-items: center; gap: .45rem;
}
.lp-btn-white:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(0,0,0,.22); color: #1a3fc4; text-decoration:none; }
.lp-btn-ghost {
  background: rgba(255,255,255,.13); border: 1.5px solid rgba(255,255,255,.35);
  color: #fff; font-weight: 600; font-size: .88rem;
  padding: .75rem 1.5rem; border-radius: 12px;
  text-decoration: none; backdrop-filter: blur(6px); transition: background .15s;
  display: inline-flex; align-items: center; gap: .45rem;
}
.lp-btn-ghost:hover { background: rgba(255,255,255,.24); color:#fff; text-decoration:none; }

.lp-hero-card-wrap {
  background: rgba(255,255,255,.13); border: 1px solid rgba(255,255,255,.24);
  border-radius: 24px; padding: 1rem; backdrop-filter: blur(12px);
}
.lp-hero-card {
  background: #fff; border-radius: 18px; padding: 1.5rem;
  box-shadow: 0 12px 40px rgba(0,0,0,.14);
}
.lp-hero-card-head { display: flex; justify-content: space-between; align-items: flex-start; gap: .75rem; }
.lp-hero-card-head h4 { font-size: .7rem; font-weight: 800; letter-spacing:.14em; text-transform:uppercase; color:#1a3fc4; margin:0; }
.lp-hero-card-head h3 { font-size: 1.15rem; font-weight: 900; color: #0f172a; margin:.3rem 0 0; }
.lp-pill { background:#eff6ff; color:#1a3fc4; font-size:.72rem; font-weight:800; padding:.3rem .85rem; border-radius:999px; white-space:nowrap; }

.lp-jalur-grid { display:grid; grid-template-columns:1fr 1fr; gap:.65rem; margin-top:.85rem; }
.lp-jalur { border-radius: 14px; padding: 1rem; text-decoration: none; display: block; transition: transform .15s; }
.lp-jalur:hover{ transform:translateY(-2px); text-decoration:none; }
.lp-jalur.ak { background:#eff6ff; }
.lp-jalur.non { background:#fdf4ff; }
.lp-jalur-label { font-size:.66rem; font-weight:800; letter-spacing:.14em; text-transform:uppercase; }
.lp-jalur.ak .lp-jalur-label { color:#1a3fc4; }
.lp-jalur.non .lp-jalur-label { color:#9333ea; }
.lp-jalur-num { font-size:2rem; font-weight:900; color:#0f172a; line-height:1; margin-top:.25rem; }
.lp-jalur-desc { font-size:.73rem; font-weight:500; color:#64748b; margin-top:.2rem; }

.lp-deadline-box { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:.85rem 1rem; margin-top:.85rem; }
.lp-deadline-box .dl { font-size:.65rem; font-weight:800; letter-spacing:.14em; text-transform:uppercase; color:#94a3b8; }
.lp-deadline-box .nm { font-size:.93rem; font-weight:800; color:#0f172a; margin-top:.3rem; }
.lp-deadline-box .dt { font-size:.8rem; font-weight:700; color:#b45309; margin-top:.15rem; }


.lp-wave { position: absolute; bottom: 0; left: 0; right: 0; height: 70px; overflow: hidden; line-height: 0; }
.lp-wave svg { display:block; width:100%; height:100%; }

.lp-fitur {
  max-width: 1200px; margin: 0 auto;
  display: grid; grid-template-columns: repeat(4,1fr);
  gap: 1.25rem; padding: 3rem 1.5rem;
}
@media(max-width:900px){ .lp-fitur{grid-template-columns:repeat(2,1fr);} }
@media(max-width:500px){ .lp-fitur{grid-template-columns:1fr;} }
.lp-fitur-card {
  background: #fff; border-radius: 20px; padding: 1.75rem 1.5rem; text-align: center;
  box-shadow: 0 4px 20px rgba(0,0,0,.06); border: 1px solid #e2e8f0;
  transition: transform .2s, box-shadow .2s;
}
.lp-fitur-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(26,63,196,.1); }
.lp-fitur-icon {
  width: 56px; height: 56px; border-radius: 16px; background: #eff6ff; color: #1a3fc4;
  font-size: 1.4rem; display: flex; align-items:center; justify-content:center; margin: 0 auto .9rem;
}
.lp-fitur-icon svg { width:26px; height:26px; }
.lp-fitur-card h3 { font-size: .95rem; font-weight: 800; color: #0f172a; margin: 0 0 .4rem; }
.lp-fitur-card p  { font-size: .82rem; color: #64748b; font-weight: 400; margin: 0; line-height: 1.6; }


.lp-section { padding: 4rem 1.5rem; }
.lp-section-inner { max-width: 1200px; margin: 0 auto; }
.lp-section-title { text-align: center; margin-bottom: 2.5rem; }
.lp-section-title .eyebrow { font-size:.7rem; font-weight:800; letter-spacing:.2em; text-transform:uppercase; color:#1a3fc4; }
.lp-section-title h2 { font-size: clamp(1.6rem,3vw,2.2rem); font-weight:900; color:#0f172a; margin:.4rem 0 .6rem; }
.lp-section-title p  { font-size:.93rem; color:#64748b; max-width:500px; margin:0 auto; line-height:1.7; }


.lp-tentang-bg { background: #f8fafc; }
.lp-about-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.25rem; margin-bottom:2.5rem; }
@media(max-width:768px){ .lp-about-grid{grid-template-columns:1fr;} }
.lp-about-card {
  background:#fff; border-radius:20px; padding:1.75rem 1.5rem; text-align:center;
  border:1px solid #e2e8f0; box-shadow:0 2px 12px rgba(0,0,0,.05);
}
.lp-about-card .lp-about-icon { font-size:1.75rem; color:#1a3fc4; margin-bottom:.75rem; display:flex; justify-content:center; }
.lp-about-card .lp-about-icon svg { width:32px; height:32px; }
.lp-about-card h3 { font-size:.95rem; font-weight:800; color:#0f172a; margin:0 0 .4rem; }
.lp-about-card p  { font-size:.82rem; color:#64748b; margin:0; line-height:1.6; }


.lp-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:1.25rem; }
@media(max-width:900px){ .lp-stats{grid-template-columns:repeat(2,1fr);} }
@media(max-width:500px){ .lp-stats{grid-template-columns:1fr;} }
.lp-stat {
  background: linear-gradient(135deg,#1a3fc4,#3b5fe8);
  border-radius:20px; padding:2rem 1.5rem; text-align:center; color:#fff;
}
.lp-stat h2 { font-size:2.8rem; font-weight:900; margin:0; color:#fff; }
.lp-stat p  { font-size:.85rem; font-weight:500; margin:.4rem 0 0; color:rgba(255,255,255,.8); }


.lp-beasiswa-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.5rem; }
@media(max-width:900px){ .lp-beasiswa-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px){ .lp-beasiswa-grid{grid-template-columns:1fr;} }
.lp-section-footer { text-align:center; margin-top:2.5rem; }
.lp-btn-primary {
  background:#1a3fc4; color:#fff; font-weight:700; font-size:.9rem;
  padding:.8rem 2rem; border-radius:12px; text-decoration:none;
  box-shadow:0 6px 20px rgba(26,63,196,.3); transition:background .15s, transform .15s; display:inline-block;
}
.lp-btn-primary:hover { background:#0f2a8a; color:#fff; text-decoration:none; transform:translateY(-2px); }


.lp-deadline-section {
  background:linear-gradient(135deg,#fffbeb,#fef3c7); border-top:1.5px solid #fde68a; border-bottom:1.5px solid #fde68a;
  border-radius:0; padding:2rem; margin: 0 0 3rem;
  max-width:100%; box-shadow:0 4px 20px rgba(245,158,11,.1);
}
.lp-deadline-section-inner { max-width:1200px; margin:0 auto; }
.lp-deadline-head { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem; margin-bottom:1.25rem; }
.lp-deadline-head .eyebrow { font-size:.68rem; font-weight:800; letter-spacing:.18em; text-transform:uppercase; color:#b45309; }
.lp-deadline-head h3 { font-size:1.3rem; font-weight:900; color:#0f172a; margin:.2rem 0 0; }
.lp-btn-amber {
  background:#f59e0b; color:#fff; font-weight:700; font-size:.85rem;
  padding:.65rem 1.4rem; border-radius:10px; text-decoration:none; white-space:nowrap; transition:background .15s;
}
.lp-btn-amber:hover{ background:#d97706; color:#fff; text-decoration:none; }
.lp-soon-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
@media(max-width:768px){ .lp-soon-grid{grid-template-columns:1fr;} }
.lp-soon-card {
  background:#fff; border-radius:14px; padding:1rem 1.1rem; border:1px solid #fde68a;
  text-decoration:none; display:block; transition:transform .15s, box-shadow .15s;
}
.lp-soon-card:hover{ transform:translateY(-2px); box-shadow:0 8px 24px rgba(245,158,11,.15); text-decoration:none; }
.lp-soon-card .name { font-size:.93rem; font-weight:800; color:#0f172a; display:block; }
.lp-soon-card .date { font-size:.8rem; font-weight:700; color:#b45309; margin-top:.3rem; display:block; }


.lp-kontak-bg { background: #f8fafc; }
.lp-kontak-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1.25rem; }
@media(max-width:900px){ .lp-kontak-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:500px){ .lp-kontak-grid{grid-template-columns:1fr;} }
.lp-kontak-card {
  background:#fff; border-radius:20px; padding:1.5rem; border:1px solid #e2e8f0;
  box-shadow:0 2px 12px rgba(0,0,0,.05); display:flex; align-items:flex-start; gap:1rem; transition:transform .15s;
}
.lp-kontak-card:hover{ transform:translateY(-3px); }
.lp-kontak-icon {
  width:46px; height:46px; border-radius:12px; background:#eff6ff; color:#1a3fc4;
  display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0;
}
.lp-kontak-icon svg { width:22px; height:22px; }
.lp-kontak-card h3 { font-size:.85rem; font-weight:800; color:#0f172a; margin:0 0 .25rem; }
.lp-kontak-card p  { font-size:.82rem; color:#64748b; margin:0; }
</style>


<section class="lp-hero" id="beranda">
  <div class="lp-hero-dots"></div>
  <div class="lp-hero-blob1"></div>
  <div class="lp-hero-blob2"></div>
  <div class="lp-hero-inner">
    <div>
      <span class="lp-hero-badge">
        <span class="lp-hero-badge-dot"></span>
        Portal Beasiswa Mahasiswa
      </span>
      <h1>Temukan Beasiswa <span>Terbaik</span><br>Untuk Masa Depanmu</h1>
      <p class="lp-hero-desc">Platform modern untuk mencari rekomendasi beasiswa mahasiswa terbaik di Indonesia melalui jalur akademik dan non akademik.</p>
      <div class="lp-hero-actions">
        <a href="<?php echo e(url('auth/login.php')); ?>" class="lp-btn-white">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0v-2z"/><path fill-rule="evenodd" d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/></svg>
          Login
        </a>
      </div>
    </div>
    <div>
      <div class="lp-hero-card-wrap">
        <div class="lp-hero-card">
          <div class="lp-hero-card-head">
            <div>
              <h4>Ringkasan Program</h4>
              <h3>Pilih jalur yang paling sesuai.</h3>
            </div>
          </div>
          <div class="lp-jalur-grid">
            <a href="<?php echo e(url('beasiswa/index.php?kategori=Akademik')); ?>" class="lp-jalur ak">
              <span class="lp-jalur-label">Akademik</span>
              <div class="lp-jalur-num"><?php echo e($totalAkademik); ?></div>
              <div class="lp-jalur-desc">Prestasi, riset & karya tulis.</div>
            </a>
            <a href="<?php echo e(url('beasiswa/index.php?kategori=Non+Akademik')); ?>" class="lp-jalur non">
              <span class="lp-jalur-label">Non Akademik</span>
              <div class="lp-jalur-num"><?php echo e($totalNonAkademik); ?></div>
              <div class="lp-jalur-desc">Organisasi, seni & olahraga.</div>
            </a>
          </div>
          <?php if ($nextOpen): ?>
          <div class="lp-deadline-box">
            <div class="dl">Deadline terdekat</div>
            <div class="nm"><?php echo e($nextOpen['nama']); ?></div>
            <div class="dt"><?php echo e(deadlineMessage($nextOpen)); ?></div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="lp-wave">
    <svg viewBox="0 0 1440 70" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,40 C360,80 1080,0 1440,40 L1440,70 L0,70 Z" fill="#ffffff"/>
    </svg>
  </div>
</section>


<div class="lp-fitur">
  <div class="lp-fitur-card">
    <div class="lp-fitur-icon">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
    </div>
    <h3>Rekomendasi Tepat</h3>
    <p>Beasiswa mahasiswa sesuai jalur Akademik maupun Non Akademik.</p>
  </div>
  <div class="lp-fitur-card">
    <div class="lp-fitur-icon">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
    </div>
    <h3>Informasi Lengkap</h3>
    <p>Syarat, berkas, dan deadline beasiswa mahasiswa tersaji lengkap.</p>
  </div>
  <div class="lp-fitur-card">
    <div class="lp-fitur-icon">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/></svg>
    </div>
    <h3>Mudah Digunakan</h3>
    <p>Cari dan daftar beasiswa mahasiswa dari mana saja, kapan saja.</p>
  </div>
  <div class="lp-fitur-card">
    <div class="lp-fitur-icon">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
    </div>
    <h3>Terpercaya</h3>
    <p>Data beasiswa mahasiswa valid dan selalu diperbarui admin.</p>
  </div>
</div>


<section class="lp-section lp-tentang-bg" id="tentang">
  <div class="lp-section-inner">
    <div class="lp-section-title">
      <span class="eyebrow">Tentang Kami</span>
      <h2>Tentang Website</h2>
      <p>Platform informasi beasiswa khusus mahasiswa jalur Akademik dan Non Akademik.</p>
    </div>
    <div class="lp-about-grid">
      <div class="lp-about-card">
        <div class="lp-about-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/></svg>
        </div>
        <h3>Khusus Mahasiswa</h3>
        <p>Semua beasiswa ditujukan untuk mahasiswa aktif jalur Akademik dan Non Akademik.</p>
      </div>
      <div class="lp-about-card">
        <div class="lp-about-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
        </div>
        <h3>Banyak Mahasiswa</h3>
        <p>Digunakan mahasiswa dari berbagai universitas di seluruh Indonesia.</p>
      </div>
      <div class="lp-about-card">
        <div class="lp-about-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
        </div>
        <h3>Selalu Update</h3>
        <p>Info beasiswa mahasiswa terbaru selalu diperbarui berkala oleh admin.</p>
      </div>
    </div>

    <div class="lp-stats">
      <div class="lp-stat">
        <h2><?php echo e($totalBeasiswa); ?>+</h2>
        <p>Total Beasiswa</p>
      </div>
      <div class="lp-stat">
        <h2><?php echo e($totalAkademik); ?>+</h2>
        <p>Beasiswa Akademik</p>
      </div>
      <div class="lp-stat">
        <h2><?php echo e($totalNonAkademik); ?>+</h2>
        <p>Beasiswa Non Akademik</p>
      </div>
      <div class="lp-stat">
        <h2><?php echo e($totalPendaftar); ?>+</h2>
        <p>Total Pendaftar</p>
      </div>
    </div>
  </div>
</section>

<?php if ($closingSoon): ?>
<div class="lp-deadline-section">
  <div class="lp-deadline-section-inner">
    <div class="lp-deadline-head">
      <div>
        <p class="eyebrow">&#9200; Deadline Dekat</p>
        <h3>Beasiswa yang segera tutup</h3>
      </div>
      <a href="<?php echo e(url('beasiswa/index.php')); ?>" class="lp-btn-amber">Lihat Semua &rarr;</a>
    </div>
    <div class="lp-soon-grid">
      <?php foreach ($closingSoon as $soon): ?>
        <a href="<?php echo e(url('beasiswa/detail.php?id=' . (int) $soon['id'])); ?>" class="lp-soon-card">
          <span class="name"><?php echo e($soon['nama']); ?></span>
          <span class="date"><?php echo e(deadlineMessage($soon)); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>


<section class="lp-section" id="beasiswa">
  <div class="lp-section-inner">
    <div class="lp-section-title">
      <span class="eyebrow">Pilihan Beasiswa</span>
      <h2>Beasiswa Smart Scholarship</h2>
      <p>Rekomendasi beasiswa terbaik tahun ini.</p>
    </div>
    <div class="lp-beasiswa-grid">
      <?php foreach ($beasiswaList as $beasiswa): ?>
        <?php renderBeasiswaCard($beasiswa); ?>
      <?php endforeach; ?>
    </div>
    <div class="lp-section-footer">
      <a href="<?php echo e(url('beasiswa/index.php')); ?>" class="lp-btn-primary">
        Lihat Semua Beasiswa
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" style="display:inline;margin-left:.35rem;vertical-align:middle"><path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/></svg>
      </a>
    </div>
  </div>
</section>


<section class="lp-section lp-kontak-bg" id="kontak" style="scroll-margin-top: 100px;">
  <div class="lp-section-inner">
    <div class="lp-section-title">
      <span class="eyebrow">Hubungi Kami</span>
      <h2>Kontak SmartScholarship</h2>
      <p>Hubungi kami melalui informasi resmi di bawah ini.</p>
    </div>
    <div class="lp-kontak-grid">
      <div class="lp-kontak-card">
        <div class="lp-kontak-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
        </div>
        <div><h3>Email</h3><p>smartscholarship@gmail.com</p></div>
      </div>
      <div class="lp-kontak-card">
        <div class="lp-kontak-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/></svg>
        </div>
        <div><h3>Instagram</h3><p>@smartscholarship</p></div>
      </div>
      <div class="lp-kontak-card">
        <div class="lp-kontak-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"/></svg>
        </div>
        <div><h3>WhatsApp</h3><p>+62 851-2103-1101</p></div>
      </div>
      <div class="lp-kontak-card">
        <div class="lp-kontak-icon">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.748l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        </div>
        <div><h3>Twitter / X</h3><p>@smartscholarship</p></div>
      </div>
    </div>
  </div>
</section>

<?php require ROOT_PATH . '/includes/footer.php'; ?>