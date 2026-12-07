<?php
/**
 * HALAMAN BERANDA INFORA
 * File ini menampilkan halaman publik, mengambil pengaduan yang dipublikasikan,
 * dan mengarahkan tombol utama sesuai status login serta peran pengguna.
 */
require_once __DIR__ . '/config/app.php';

// Memeriksa apakah pengunjung sudah login agar tombol navigasi sesuai kondisinya.
$loggedIn = !empty($_SESSION['user_id']);

// Menentukan tujuan tombol pengaduan berdasarkan peran pengguna.
$startLink = !$loggedIn ? 'auth/login.php' : (($_SESSION['role'] ?? '') === 'Pelapor' ? 'pelapor/buat-pengaduan.php' : home_url(''));

// Mengambil maksimal enam pengaduan yang sudah diizinkan tampil untuk publik.
$published = $pdo->query("SELECT c.complaint_title, c.complaint_description, c.status, c.complaint_date,
                                  NULLIF(c.reported_location, '') AS public_location,
                                  f.facility_name
                           FROM complaints c LEFT JOIN facilities f ON f.facility_id=c.facility_id
                           WHERE c.is_published=1 ORDER BY c.complaint_date DESC LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- Pengaturan viewport membuat layout menyesuaikan ukuran layar ponsel. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="INFORA membantu mahasiswa dan dosen melaporkan serta memantau pengaduan fasilitas Program Studi Informatika UNTAN.">
    <title>INFORA | Pengaduan Fasilitas Informatika UNTAN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="home-page">

<!-- HEADER: logo, navigasi ke bagian halaman, dan tombol akun. -->
<header class="navbar home-navbar">
    <a href="index.php" class="brand" aria-label="INFORA - Beranda">
        <div class="brand-logo">I</div>
        <div class="brand-copy">
            <h2>INFORA</h2>
            <span>INFORMATICS FACILITY REPORTING</span>
        </div>
    </a>

    <nav aria-label="Navigasi utama">
        <a href="#beranda">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="#fitur">Fitur</a>
        <a href="#pengaduan">Pengaduan</a>
    </nav>

    <div class="nav-buttons">
        <?php if ($loggedIn): ?>
            <!-- Pengguna yang sudah login diarahkan ke dashboard sesuai perannya. -->
            <a href="<?= e(home_url('')) ?>" class="btn-login">Dashboard</a>
            <a href="auth/logout.php" class="btn-register">Keluar</a>
        <?php else: ?>
            <!-- Pengunjung dapat masuk atau membuat akun baru. -->
            <a href="auth/login.php" class="btn-login">Masuk</a>
            <a href="auth/register.php" class="btn-register">Daftar</a>
        <?php endif; ?>
    </div>
</header>

<main>
    <!-- HERO: foto gedung menjadi fokus visual utama halaman beranda. -->
    <section class="hero hero-photo" id="beranda">
        <img class="hero-image" src="assets/images/gedung-informatika.jpg" alt="Gedung Program Studi Informatika">
        <div class="hero-shade"></div>
        <div class="hero-content">
            <span class="hero-tag"><span class="tag-dot"></span> PROGRAM STUDI INFORMATIKA UNTAN</span>
            <h1>Fasilitas Terjaga,<br><span>Aktivitas Lebih Nyaman.</span></h1>
            <p>
                Sampaikan pengaduan fasilitas di lingkungan Program Studi Informatika
                dengan mudah, dan pantau proses penanganannya melalui satu platform.
            </p>
            <div class="hero-buttons">
                <a href="<?= e($startLink) ?>" class="btn-primary">Buat Pengaduan <span aria-hidden="true">→</span></a>
                <a href="#tentang" class="btn-hero-outline">Jelajahi INFORA</a>
            </div>
        </div>
        <div class="hero-caption">
            <span>INFORA</span>
            <span>Sistem Pengelolaan dan Pengaduan Fasilitas</span>
        </div>
    </section>

    <!-- STRIP INFORMASI: ringkasan manfaat utama setelah area foto. -->
    <section class="quick-info" aria-label="Ringkasan layanan">
        <div class="quick-info-item">
            <span class="quick-icon">01</span>
            <div><strong>Laporkan</strong><small>Sampaikan kendala fasilitas</small></div>
        </div>
        <div class="quick-info-item">
            <span class="quick-icon">02</span>
            <div><strong>Pantau</strong><small>Lihat perkembangan laporan</small></div>
        </div>
        <div class="quick-info-item">
            <span class="quick-icon">03</span>
            <div><strong>Tindak Lanjut</strong><small>Admin mengelola pengaduan</small></div>
        </div>
    </section>

    <!-- TENTANG: penjelasan singkat tujuan website. -->
    <section class="about section home-about" id="tentang">
        <div class="about-photo-wrap">
            <img src="assets/images/gedung-informatika.jpg" alt="Tampak depan gedung Program Studi Informatika">
            <span class="about-photo-label">INFORMATIKA UNTAN</span>
        </div>
        <div class="about-copy">
            <span class="eyebrow">MENGENAL INFORA</span>
            <h2>Satu ruang digital untuk fasilitas yang lebih terkelola.</h2>
            <p>
                INFORA merupakan sistem informasi berbasis web yang membantu mahasiswa
                dan dosen menyampaikan pengaduan fasilitas serta memantau tindak lanjutnya.
                Informasi pengaduan yang dipublikasikan juga dapat dilihat oleh pengunjung.
            </p>
            <a href="#fitur" class="text-link">Kenali fitur INFORA <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <!-- FITUR: tiga fungsi inti sistem yang dijelaskan untuk pengunjung. -->
    <section class="features-section section" id="fitur">
        <div class="section-heading">
            <span class="eyebrow">LAYANAN INFORA</span>
            <h2>Pelaporan fasilitas jadi lebih terarah</h2>
            <p>Alur pengaduan dan tindak lanjut fasilitas tersedia dalam satu sistem.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card">
                <div class="feature-icon">01</div>
                <h3>Pengaduan Mudah</h3>
                <p>Mahasiswa dan dosen dapat menyampaikan laporan kerusakan fasilitas melalui formulir online.</p>
            </article>
            <article class="feature-card">
                <div class="feature-icon">02</div>
                <h3>Pemantauan Status</h3>
                <p>Pelapor dapat melihat perkembangan pengaduan dari proses verifikasi hingga selesai.</p>
            </article>
            <article class="feature-card">
                <div class="feature-icon">03</div>
                <h3>Pengelolaan Terpusat</h3>
                <p>Admin dapat mengelola kategori, fasilitas, status, dan catatan tindak lanjut laporan.</p>
            </article>
        </div>
    </section>

    <!-- PENGADUAN PUBLIK: hanya menampilkan laporan yang sudah dipublikasikan admin. -->
    <section class="complaints section home-complaints" id="pengaduan">
        <div class="section-heading">
            <span class="eyebrow">INFORMASI PENGADUAN</span>
            <h2>Pantau Pengaduan Fasilitas</h2>
            <p>Berikut pengaduan yang telah dipublikasikan dan dapat dilihat oleh pengunjung.</p>
        </div>

        <?php if ($published): ?>
            <div class="public-complaint-grid">
                <?php foreach ($published as $item): ?>
                    <!-- Setiap kartu menampilkan ringkasan laporan tanpa identitas pelapor. -->
                    <article class="public-complaint-card">
                        <div class="public-card-top">
                            <span class="public-status <?= e(status_class($item['status'])) ?>"><?= e($item['status']) ?></span>
                            <span class="public-date"><?= e(date('d M Y', strtotime($item['complaint_date']))) ?></span>
                        </div>
                        <h3><?= e($item['complaint_title']) ?></h3>
                        <p><?= e(mb_strimwidth($item['complaint_description'], 0, 150, '…')) ?></p>
                        <div class="public-location"><span aria-hidden="true">⌖</span><?= e($item['public_location'] ?: $item['facility_name']) ?></div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Pesan alternatif ditampilkan ketika belum ada laporan publik. -->
            <div class="empty-state">
                <div class="empty-icon">i</div>
                <h3>Belum Ada Pengaduan Dipublikasikan</h3>
                <p>Pengaduan yang telah dipublikasikan admin akan muncul di bagian ini.</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- CTA: ajakan untuk masuk dan membuat pengaduan. -->
    <section class="cta home-cta">
        <span class="eyebrow">BERSAMA MENJAGA FASILITAS</span>
        <h2>Menemukan fasilitas yang bermasalah?</h2>
        <p>Bantu kami menjaga fasilitas Program Studi Informatika tetap berfungsi dengan baik.</p>
        <a href="<?= e($startLink) ?>" class="btn-light">Mulai Buat Pengaduan <span aria-hidden="true">→</span></a>
    </section>
</main>

<!-- FOOTER: identitas singkat dan informasi hak cipta website. -->
<footer class="home-footer">
    <div class="footer-brand">
        <h3>INFORA</h3>
        <p>INFORMATICS FACILITY REPORTING</p>
    </div>
    <p>© 2026 Program Studi Informatika. All rights reserved.</p>
</footer>

<!-- JavaScript umum untuk interaksi form dan tombol pada website. -->
<script src="assets/js/app.js"></script>
</body>
</html>
