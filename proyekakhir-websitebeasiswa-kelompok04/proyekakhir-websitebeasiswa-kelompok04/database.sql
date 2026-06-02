DROP DATABASE IF EXISTS db_beasiswa;
CREATE DATABASE db_beasiswa;
USE db_beasiswa;

SET FOREIGN_KEY_CHECKS = 0;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE ADMIN (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(150) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    no_hp VARCHAR(30) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    status_user ENUM('Mahasiswa') NOT NULL DEFAULT 'Mahasiswa',
    jalur_beasiswa ENUM('Akademik', 'Non Akademik') NOT NULL DEFAULT 'Akademik',
    asal_perguruan VARCHAR(150) NULL,
    jurusan VARCHAR(120) NULL,
    minat VARCHAR(180) NULL,
    tanggal_lahir DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE beasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(160) NOT NULL,
    penyelenggara VARCHAR(160) NOT NULL,
    kategori ENUM('Akademik', 'Non Akademik') NOT NULL,
    jalur VARCHAR(100) NOT NULL,
    target_penerima VARCHAR(120) NOT NULL DEFAULT 'Mahasiswa aktif',
    deskripsi TEXT NOT NULL,
    tentang TEXT NOT NULL,
    persyaratan TEXT NOT NULL,
    persyaratan_berkas TEXT NOT NULL,
    benefit TEXT NOT NULL,
    kuota INT NOT NULL DEFAULT 0,
    nominal DECIMAL(12,2) NOT NULL DEFAULT 0,
    tanggal_mulai DATE NOT NULL,
    deadline DATE NOT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_beasiswa_kategori (kategori),
    INDEX idx_beasiswa_periode (tanggal_mulai, deadline)
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Status alur: Terdaftar -> Diproses -> Dicek -> Lulus/Tidak Lulus
-- Status lanjutan setelah Lulus: Menunggu Daftar Ulang -> Sudah Daftar Ulang / Tidak Daftar Ulang
CREATE TABLE pendaftar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pendaftaran VARCHAR(40) NOT NULL UNIQUE,
    user_id INT NULL,
    beasiswa_id INT NOT NULL,
    nama_lengkap VARCHAR(150) NOT NULL,
    email VARCHAR(120) NOT NULL,
    no_hp VARCHAR(30) NOT NULL,
    asal_sekolah VARCHAR(150) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    nilai_rata DECIMAL(5,2) NOT NULL,
    penghasilan_ortu DECIMAL(12,2) NOT NULL,
    berkas VARCHAR(255) NULL,
    status ENUM('Terdaftar','Diproses','Dicek','Lulus','Tidak Lulus','Menunggu Daftar Ulang','Sudah Daftar Ulang','Tidak Daftar Ulang') NOT NULL DEFAULT 'Terdaftar',
    tanggal_pengumuman DATE NULL,
    catatan_admin TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pendaftar_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_pendaftar_beasiswa FOREIGN KEY (beasiswa_id) REFERENCES beasiswa(id) ON DELETE CASCADE
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pendaftar_berkas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pendaftar_id INT NOT NULL,
    nama_persyaratan VARCHAR(180) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pendaftar_berkas FOREIGN KEY (pendaftar_id) REFERENCES pendaftar(id) ON DELETE CASCADE
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE komentar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    beasiswa_id INT NOT NULL,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(120) NOT NULL,
    isi_komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_komentar_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_komentar_beasiswa FOREIGN KEY (beasiswa_id) REFERENCES beasiswa(id) ON DELETE CASCADE
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel kontak admin untuk informasi daftar ulang offline
CREATE TABLE kontak_admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_wa VARCHAR(30) NOT NULL,
    email VARCHAR(120) NOT NULL,
    jam_layanan VARCHAR(100) NOT NULL DEFAULT 'Senin - Jumat, 08.00 - 16.00 WIB',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO ADMIN (username, email, password_hash, nama) VALUES
('admin', 'admin@smartscholarship.local', '$2y$12$4ThoZuhbOi0tIm7F65l7QOMeZuUeQb7byohJz5gshoC5czQ0v7FKO', 'Admin');

INSERT INTO kontak_admin (nama, no_wa, email, jam_layanan) VALUES
('Admin Smart Scholarship', '081234567800', 'admin@smartscholarship.local', 'Senin - Jumat, 08.00 - 16.00 WIB');

INSERT INTO users (nama_lengkap, email, no_hp, password_hash, status_user, jalur_beasiswa, asal_perguruan, jurusan, minat, tanggal_lahir) VALUES
('Raka Pratama', 'raka@mahasiswa.test', '081234567801', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Akademik', 'Universitas Nusantara', 'Teknik Informatika', 'Riset data dan pengembangan aplikasi', '2003-04-17'),
('Maya Lestari', 'maya@mahasiswa.test', '081234567802', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Non Akademik', 'Universitas Nusantara', 'Manajemen', 'Organisasi dan kegiatan sosial', '2002-08-11'),
('Budi Santoso', 'budi@mahasiswa.test', '081234567803', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Akademik', 'Universitas Maju', 'Sistem Informasi', 'Pengembangan web dan mobile', '2001-06-22'),
('Sari Dewi', 'sari@mahasiswa.test', '081234567804', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Non Akademik', 'Universitas Nusantara', 'Komunikasi', 'Jurnalistik dan media digital', '2002-03-15'),
('Andi Wijaya', 'andi@mahasiswa.test', '081234567805', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Akademik', 'Institut Teknologi Nasional', 'Teknik Elektro', 'Robotika dan IoT', '2000-11-30'),
('Fitri Handayani', 'fitri@mahasiswa.test', '081234567806', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Akademik', 'Universitas Nusantara', 'Kedokteran', 'Penelitian kesehatan masyarakat', '2001-09-05'),
('Hendra Gunawan', 'hendra@mahasiswa.test', '081234567807', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Non Akademik', 'Universitas Sinar Bangsa', 'Ekonomi', 'Wirausaha dan keuangan', '2002-12-18'),
('Lina Susanti', 'lina@mahasiswa.test', '081234567808', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Akademik', 'Universitas Maju', 'Matematika', 'Analisis data dan statistik', '2001-07-24'),
('Dimas Ardianto', 'dimas@mahasiswa.test', '081234567809', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Non Akademik', 'Universitas Nusantara', 'Desain Komunikasi Visual', 'Desain grafis dan animasi', '2003-02-09'),
('Putri Ayu', 'putri@mahasiswa.test', '081234567810', '$2y$12$wjE9Ao.gN7x6l0NRmCMDTeEzBYUKWBr0PZ6aiLcs38yHLekl1NIE6', 'Mahasiswa', 'Akademik', 'Universitas Cendekia', 'Farmasi', 'Penelitian obat herbal', '2002-05-14');

INSERT INTO beasiswa (nama, penyelenggara, kategori, jalur, target_penerima, deskripsi, tentang, persyaratan, persyaratan_berkas, benefit, kuota, nominal, tanggal_mulai, deadline, STATUS) VALUES
('Beasiswa Prestasi Akademik 2026', 'Smart Scholarship', 'Akademik', 'Prestasi akademik', 'Mahasiswa aktif S1/D4 semester 2-6', 'Program bantuan pendidikan untuk mahasiswa dengan nilai akademik baik dan komitmen belajar yang kuat.', 'Beasiswa ini membantu mahasiswa menjaga prestasi kuliah, mengikuti pembinaan akademik, dan menyiapkan rencana studi yang lebih terarah.', 'Mahasiswa aktif S1/D4\nIPK minimal 3.40 atau nilai setara\nTidak sedang menerima beasiswa penuh lain\nBersedia mengikuti pembinaan akademik', 'Kartu Tanda Mahasiswa (KTM)\nKHS atau transkrip nilai terbaru\nSurat rekomendasi dosen wali\nSertifikat prestasi akademik jika ada', 'Bantuan UKT\nMentoring akademik\nKelas persiapan karier\nSertifikat penerima', 35, 3500000, '2026-05-18', '2026-05-29', 'aktif'),
('Beasiswa Riset Data dan Teknologi', 'Lab Inovasi Kampus', 'Akademik', 'Riset dan teknologi', 'Mahasiswa aktif bidang sains, data, atau teknologi', 'Beasiswa untuk mahasiswa yang memiliki minat riset, data, pemrograman, dan pengembangan produk digital.', 'Program ini mendorong mahasiswa membuat karya teknologi sederhana yang dapat membantu kampus atau masyarakat sekitar.', 'Mahasiswa aktif minimal semester 3\nIPK minimal 3.25\nMemiliki ide riset atau proyek teknologi\nBersedia mempresentasikan hasil karya', 'Kartu Tanda Mahasiswa (KTM)\nKHS atau transkrip nilai terbaru\nProposal proyek atau riset singkat\nPortofolio produk digital jika ada', 'Dana proyek\nBimbingan mentor teknologi\nShowcase karya\nSertifikat dan rekomendasi mentor', 25, 5000000, '2026-05-21', '2026-06-04', 'aktif'),
('Beasiswa Karya Ilmiah Nusantara', 'Rumah Cendekia Muda', 'Akademik', 'Karya tulis dan publikasi', 'Mahasiswa aktif semua jurusan', 'Dukungan bagi mahasiswa yang aktif menulis karya ilmiah, mengikuti lomba esai, atau menyiapkan publikasi.', 'Beasiswa ini fokus pada pengembangan literasi ilmiah agar mahasiswa mampu menyusun gagasan, data, dan solusi secara sistematis.', 'Mahasiswa aktif S1/D4\nPernah membuat karya tulis/esai/makalah\nMemiliki rencana publikasi atau lomba\nMengikuti klinik penulisan daring', 'Kartu Tanda Mahasiswa (KTM)\nKHS atau transkrip nilai terbaru\nContoh karya tulis/esai terbaik\nSurat pernyataan komitmen mengikuti klinik penulisan', 'Bantuan biaya pendidikan\nKelas penulisan ilmiah\nReview karya oleh mentor\nKesempatan publikasi di kanal kampus', 30, 2750000, '2026-05-24', '2026-06-08', 'aktif'),
('Beasiswa Tutor Muda Kampus', 'EduFuture Foundation', 'Akademik', 'Pendidikan dan pengajaran', 'Mahasiswa aktif yang berminat menjadi tutor atau mentor', 'Beasiswa untuk mahasiswa yang unggul secara akademik dan ingin berbagi ilmu melalui kegiatan tutor sebaya.', 'Program ini menghubungkan mahasiswa penerima beasiswa dengan komunitas belajar sehingga mereka bisa melatih kemampuan mengajar dan komunikasi.', 'Mahasiswa aktif minimal semester 2\nIPK minimal 3.20\nBersedia menjadi tutor minimal 2 jam per minggu\nMemiliki kemampuan komunikasi yang baik', 'Kartu Tanda Mahasiswa (KTM)\nKHS atau transkrip nilai terbaru\nSurat rekomendasi dosen atau ketua program studi\nRencana materi tutor yang ingin dibawakan', 'Bantuan UKT\nPelatihan microteaching\nSertifikat teaching fellow\nJaringan tutor kampus', 30, 3000000, '2026-05-01', '2026-05-21', 'aktif'),
('Beasiswa Talenta Non Akademik 2026', 'Smart Scholarship', 'Non Akademik', 'Organisasi dan prestasi non akademik', 'Mahasiswa aktif dengan pengalaman organisasi, relawan, seni, olahraga, atau karya kreatif', 'Program bantuan untuk mahasiswa yang aktif berkegiatan dan memiliki prestasi di luar akademik.', 'Beasiswa ini mendukung mahasiswa yang membangun dampak lewat organisasi, kegiatan sosial, seni, olahraga, atau karya kreatif.', 'Mahasiswa aktif S1/D4\nMemiliki pengalaman organisasi, relawan, seni, olahraga, atau karya kreatif\nMemiliki dokumentasi kegiatan atau portofolio\nBersedia mengikuti laporan perkembangan kegiatan', 'Kartu Tanda Mahasiswa (KTM)\nSertifikat atau bukti kegiatan\nPortofolio atau dokumentasi kegiatan\nSurat keterangan aktif organisasi/UKM/komunitas jika ada', 'Bantuan biaya kegiatan\nMentoring pengembangan diri\nSertifikat penerima\nKesempatan publikasi kegiatan', 28, 3000000, '2026-05-19', '2026-05-31', 'aktif'),
('Beasiswa Relawan dan Organisasi', 'GerakBaik Community', 'Non Akademik', 'Relawan dan kepemimpinan sosial', 'Mahasiswa aktif semua jurusan', 'Beasiswa untuk mahasiswa yang aktif menjadi relawan, memimpin komunitas, atau membuat dampak sosial.', 'Program ini mendukung mahasiswa non akademik yang punya rekam jejak kontribusi sosial dan rencana kegiatan yang realistis.', 'Mahasiswa aktif S1/D4\nPernah mengikuti kegiatan relawan atau komunitas\nMemiliki rencana program sosial 3 bulan\nBersedia membuat laporan dampak', 'Kartu Tanda Mahasiswa (KTM)\nSertifikat atau surat keterangan relawan\nPortofolio kegiatan sosial\nRencana kontribusi sosial', 'Dana kegiatan sosial\nMentoring leadership\nEksposur media komunitas\nSertifikat penerima', 30, 3200000, '2026-05-22', '2026-06-05', 'aktif'),
('Beasiswa Seni Budaya Kampus', 'KreasiNusa Foundation', 'Non Akademik', 'Seni, budaya, dan kreatif', 'Mahasiswa aktif dengan portofolio seni atau budaya', 'Dukungan untuk mahasiswa yang memiliki bakat seni, budaya, desain, film, musik, tari, atau kreatif digital.', 'Program ini membantu mahasiswa kreatif mengembangkan karya dan tampil di ruang publik kampus maupun komunitas.', 'Mahasiswa aktif S1/D4\nMemiliki portofolio karya seni/kreatif\nPernah mengikuti pentas, lomba, pameran, atau proyek kreatif\nBersedia membuat karya akhir program', 'Kartu Tanda Mahasiswa (KTM)\nPortofolio karya seni/budaya/kreatif\nSertifikat atau dokumentasi kegiatan\nProposal karya akhir program', 'Dana produksi karya\nSesi kurasi portofolio\nShowcase karya\nSertifikat dan publikasi karya', 20, 4500000, '2026-05-03', '2026-05-23', 'aktif'),
('Beasiswa Wirausaha Muda Nusantara', 'StartUp Muda Institute', 'Non Akademik', 'Bisnis dan kewirausahaan', 'Mahasiswa aktif yang memiliki ide atau usaha awal', 'Program beasiswa untuk mahasiswa yang sedang merintis usaha kecil, social enterprise, atau produk kreatif.', 'Program ini memberi dukungan modal belajar dan pendampingan agar mahasiswa dapat menguji ide bisnis secara bertanggung jawab.', 'Mahasiswa aktif S1/D4\nMemiliki ide bisnis atau usaha berjalan\nBersedia mengikuti bootcamp bisnis\nMembuat laporan perkembangan usaha', 'Kartu Tanda Mahasiswa (KTM)\nPitch deck atau deskripsi usaha\nDokumentasi produk/usaha jika ada\nRencana pengembangan usaha', 'Modal awal usaha\nBootcamp bisnis\nMentoring validasi pasar\nDemo day bersama mentor', 22, 5500000, '2026-05-24', '2026-06-07', 'aktif'),
('Beasiswa Inovasi Digital 2026', 'TechFuture Foundation', 'Akademik', 'Teknologi dan inovasi digital', 'Mahasiswa aktif bidang teknologi informasi', 'Program dukungan bagi mahasiswa yang mengembangkan solusi digital untuk permasalahan nyata.', 'Beasiswa ini difokuskan untuk mendorong mahasiswa menciptakan aplikasi, sistem, atau produk digital yang berdampak positif.', 'Mahasiswa aktif S1/D4\nIPK minimal 3.00\nMemiliki ide atau prototype produk digital\nBersedia mengikuti demo day', 'Kartu Tanda Mahasiswa (KTM)\nKHS atau transkrip nilai terbaru\nDeskripsi produk digital\nPrototype atau mockup jika ada', 'Dana pengembangan produk\nMentoring developer senior\nPresentasi ke investor\nSertifikat inovator', 20, 6000000, '2026-05-26', '2026-06-10', 'aktif'),
('Beasiswa Kepemimpinan Mahasiswa', 'LeaderShip Academy', 'Non Akademik', 'Kepemimpinan dan manajemen', 'Mahasiswa aktif dengan pengalaman organisasi kampus', 'Program beasiswa untuk mahasiswa yang memiliki rekam jejak kepemimpinan di organisasi kampus atau komunitas.', 'Program ini mempersiapkan pemimpin muda dengan kemampuan manajemen, komunikasi, dan kolaborasi yang kuat.', 'Mahasiswa aktif minimal semester 3\nPernah menjabat pengurus organisasi kampus\nMemiliki visi program kerja yang jelas\nBersedia mengikuti leadership camp', 'Kartu Tanda Mahasiswa (KTM)\nSurat keterangan pengurus organisasi\nCV dan portofolio kepemimpinan\nEsai visi kepemimpinan', 'Beasiswa kepemimpinan\nLeadership camp\nMentoring eksekutif\nJaringan alumni pemimpin muda', 15, 4000000, '2026-05-28', '2026-06-12', 'aktif');

INSERT INTO pendaftar (kode_pendaftaran, user_id, beasiswa_id, nama_lengkap, email, no_hp, asal_sekolah, tanggal_lahir, jurusan, nilai_rata, penghasilan_ortu, berkas, STATUS, tanggal_pengumuman, catatan_admin, created_at) VALUES
('BSW-20260525-A1B2C3', 1, 1, 'Raka Pratama', 'raka@mahasiswa.test', '081234567801', 'Universitas Nusantara', '2003-04-17', 'Teknik Informatika', 92.50, 3500000, NULL, 'Lulus', '2026-05-28', 'Selamat! Kamu dinyatakan lulus seleksi beasiswa ini. Silakan ikuti jadwal daftar ulang offline.', '2026-05-25 09:30:00'),
('BSW-20260525-D4E5F6', 2, 5, 'Maya Lestari', 'maya@mahasiswa.test', '081234567802', 'Universitas Nusantara', '2002-08-11', 'Manajemen', 86.00, 2800000, NULL, 'Terdaftar', NULL, NULL, '2026-05-25 10:15:00'),
('BSW-20260526-B3C4D5', 3, 2, 'Budi Santoso', 'budi@mahasiswa.test', '081234567803', 'Universitas Maju', '2001-06-22', 'Sistem Informasi', 88.00, 4000000, NULL, 'Dicek', NULL, 'Berkas dalam proses verifikasi akhir.', '2026-05-26 08:00:00'),
('BSW-20260526-E6F7G8', 4, 6, 'Sari Dewi', 'sari@mahasiswa.test', '081234567804', 'Universitas Nusantara', '2002-03-15', 'Komunikasi', 83.50, 3200000, NULL, 'Tidak Lulus', '2026-05-27', 'Mohon maaf, berkas yang dikirimkan belum memenuhi persyaratan minimum yang ditetapkan.', '2026-05-26 09:45:00'),
('BSW-20260527-H9I0J1', 5, 3, 'Andi Wijaya', 'andi@mahasiswa.test', '081234567805', 'Institut Teknologi Nasional', '2000-11-30', 'Teknik Elektro', 90.25, 2500000, NULL, 'Diproses', NULL, 'Berkas sedang diverifikasi oleh admin.', '2026-05-27 07:30:00'),
('BSW-20260527-K2L3M4', 6, 1, 'Fitri Handayani', 'fitri@mahasiswa.test', '081234567806', 'Universitas Nusantara', '2001-09-05', 'Kedokteran', 94.00, 2000000, NULL, 'Menunggu Daftar Ulang', '2026-05-28', 'Selamat! Kamu dinyatakan lulus. Silakan hadir pada jadwal daftar ulang offline.', '2026-05-27 10:00:00'),
('BSW-20260527-N5O6P7', 7, 8, 'Hendra Gunawan', 'hendra@mahasiswa.test', '081234567807', 'Universitas Sinar Bangsa', '2002-12-18', 'Ekonomi', 80.00, 5000000, NULL, 'Terdaftar', NULL, NULL, '2026-05-27 11:30:00'),
('BSW-20260528-Q8R9S0', 8, 4, 'Lina Susanti', 'lina@mahasiswa.test', '081234567808', 'Universitas Maju', '2001-07-24', 'Matematika', 91.75, 2200000, NULL, 'Sudah Daftar Ulang', '2026-05-25', 'Selamat! Kamu dinyatakan lulus dan telah daftar ulang. Proses beasiswa akan segera dimulai.', '2026-05-28 08:15:00'),
('BSW-20260528-T1U2V3', 9, 7, 'Dimas Ardianto', 'dimas@mahasiswa.test', '081234567809', 'Universitas Nusantara', '2003-02-09', 'Desain Komunikasi Visual', 85.50, 3800000, NULL, 'Diproses', NULL, 'Portofolio dalam proses penilaian.', '2026-05-28 09:00:00'),
('BSW-20260528-W4X5Y6', 10, 2, 'Putri Ayu', 'putri@mahasiswa.test', '081234567810', 'Universitas Cendekia', '2002-05-14', 'Farmasi', 89.00, 3100000, NULL, 'Lulus', '2026-05-28', 'Selamat! Kamu dinyatakan lulus seleksi beasiswa.', '2026-05-28 10:30:00');

INSERT INTO komentar (user_id, beasiswa_id, nama, email, isi_komentar, created_at) VALUES
(1, 1, 'Raka Pratama', 'raka@mahasiswa.test', 'Informasi jadwal dan berkasnya sudah jelas untuk jalur akademik.', '2026-05-25 11:00:00'),
(2, 5, 'Maya Lestari', 'maya@mahasiswa.test', 'Kategori non akademik membantu mahasiswa yang aktif organisasi dan kegiatan sosial.', '2026-05-25 11:20:00'),
(3, 2, 'Budi Santoso', 'budi@mahasiswa.test', 'Beasiswa riset teknologi sangat cocok untuk mahasiswa yang punya proyek inovatif.', '2026-05-26 09:00:00'),
(4, 6, 'Sari Dewi', 'sari@mahasiswa.test', 'Beasiswa relawan memberikan kesempatan kepada mahasiswa yang aktif di masyarakat.', '2026-05-26 10:00:00'),
(5, 3, 'Andi Wijaya', 'andi@mahasiswa.test', 'Program karya ilmiah sangat membantu untuk pengembangan riset mahasiswa.', '2026-05-27 08:00:00'),
(6, 1, 'Fitri Handayani', 'fitri@mahasiswa.test', 'Syarat dan ketentuan beasiswa ini cukup lengkap dan mudah dipahami.', '2026-05-27 11:00:00'),
(7, 8, 'Hendra Gunawan', 'hendra@mahasiswa.test', 'Beasiswa wirausaha membuka peluang bagi mahasiswa yang punya ide bisnis menarik.', '2026-05-27 12:00:00'),
(8, 4, 'Lina Susanti', 'lina@mahasiswa.test', 'Program tutor muda sangat bermanfaat untuk mengasah kemampuan mengajar mahasiswa.', '2026-05-28 08:30:00'),
(9, 7, 'Dimas Ardianto', 'dimas@mahasiswa.test', 'Beasiswa seni budaya memberikan ruang bagi mahasiswa kreatif untuk berkembang.', '2026-05-28 09:30:00'),
(10, 2, 'Putri Ayu', 'putri@mahasiswa.test', 'Beasiswa teknologi memberikan motivasi tambahan untuk terus berinovasi.', '2026-05-28 11:00:00'),
(1, 5, 'Raka Pratama', 'raka@mahasiswa.test', 'Semoga program beasiswa ini terus berlanjut di tahun-tahun berikutnya.', '2026-05-28 13:00:00'),
(2, 6, 'Maya Lestari', 'maya@mahasiswa.test', 'Proses pendaftarannya mudah dan tidak terlalu rumit, sangat bagus.', '2026-05-28 14:00:00');
